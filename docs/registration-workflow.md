# Registration Workflow: Staff → Agent → Operator → Activation

End-to-end flow in Minu from onboarding internal staff through agent registration, data entry, operator setup, and final agent activation. Also covers the parallel **merchant registration** path where it differs.

---

## Overview

```mermaid
flowchart TD
    A[Admin / Area Sales Manager] -->|1. Register Staff| B[Sales User Created]
    B -->|Login| C[Sales Field Collector]
    C -->|2. Submit Agent Registration| D[SalesRegistration: Submitted]
    D --> E[Data Entry Queue: To Do]
    E -->|Admin distributes| F[Assigned to DE Officer]
    F -->|DE enters in CBE system| G[Queue: Submitted + CBE Short Code]
    G --> H[Registration: Data Entry Complete]
    H -->|3. DE Officer creates operator| I[RegistrationOperator created]
    I --> J[Registration: Activation Pending]
    J -->|4. Sales activates each operator| K[Registration: Activated]
```

---

## Roles Involved

| Role | Label in UI | Responsibility in this flow |
|------|-------------|----------------------------|
| **Admin** | Administrator | Creates all employee types; distributes queue; can activate operators |
| **Sales Manager** | Area Sales Manager | Registers Sales staff in their geography; manages sales team |
| **Field Collector** | Sales | Registers agents in the field; activates operators after setup |
| **Data Entry Officer** | Data Entry Officer | Enters data in external CBE system; creates operators |
| **Supervisor** | Supervisor | Monitors workflow; cannot create employees |

---

## Phase 1 — Register Staff

There are **two staff-creation paths**.

### Path A: Admin full employee management

**Who:** Admin only  
**Route:** `/employees/create` → `POST /employees`  
**Controller:** `EmployeeController`

Creates any role with manual credentials:

- Admin, Supervisor, Area Sales Manager, Sales (Field Collector), Data Entry Officer

**Required fields:**

- Name, username, email, password (+ confirmation)
- Role, employee status (active/inactive)
- Region / zone / district — **required when role = Area Sales Manager**

Area Sales Managers must have geography assigned before they can register sales staff.

---

### Path B: Quick staff registration (Sales / DE / Admin)

**Who:** Admin **or** Area Sales Manager  
**Route:** `/employees/sales/create` → `POST /employees/sales`  
**Controller:** `SalesUserController`

Streamlined onboarding with auto-generated credentials and contract upload.

| Actor | Can create |
|-------|------------|
| **Admin** | Sales, Data Entry Officer, Admin |
| **Area Sales Manager** | Sales only (inherited from manager's region/zone/district) |

**Required fields:**

- First name, last name, phone
- Role (per table above)
- Contract file (PDF/JPG/PNG, max 10 MB)

**Auto-generated credentials** (`SalesCredentialService`):

| Field | Pattern | Example (John, phone ending 78) |
|-------|---------|----------------------------------|
| **Username** | `{FIRSTNAME}{last 2 phone digits}` | `JOHN78` |
| **Username (Admin role)** | `{FIRSTNAME}AR` | `JOHNAR` |
| **Password** | `{FIRSTNAME}1234` | `JOHN1234` |
| **Email** | `{username}@sales.arcane.local` | `john78@sales.arcane.local` |

Credentials are shown once on the success screen after creation. Contract is stored at `users/{id}/contracts/`.

**Area Sales Manager constraints:**

- Geography is taken from the manager's account (not editable on the form)
- Manager must have region, zone, and district assigned or creation fails

---

### Staff login

**Route:** `/login`

- Only **active** employees can log in (`EnsureUserIsActive` middleware)
- Sales users land on the registration dashboard and can start agent registration immediately

---

## Phase 2 — Register Agent

**Who:** Sales (Field Collector), Data Entry Officer, Admin, or Supervisor  
**Route:** `/register`  
**Controller:** `SalesRegistrationController`

### Agent form fields

| Field | Required | Notes |
|-------|----------|-------|
| Registration date | Yes | Defaults to today |
| Sales name / phone | Yes | Pre-filled from logged-in user |
| Parent short code | Yes | Defaults to `SUBAGENT_SHORT_CODE` env (default `892989`) |
| TIN number | Yes | Must be unique across agent registrations |
| Trade licence number | Yes | |
| Organization name | Yes | |
| Owner name | Yes | Used later as suggested operator name |
| Region | Yes | From configured Ethiopian regions list |
| City | Yes | |
| Phone number | Yes | Agent contact |

### Required documents (agent)

| Document key | Label | Required |
|--------------|-------|----------|
| `id_front` | ID — Front | Yes |
| `trade_licence_page1` | Trade Licence — Page 1 | Yes |
| `contract_page1` | Contract — Page 1 | Yes |
| `id_back`, `trade_licence_page2`, `contract_page2` | Optional extras | No |

### Draft vs submit

| Action | Route | Result |
|--------|-------|--------|
| **Save draft** | `POST /register/agent/draft` | Status = `draft`, reference `AG-{YEAR}-{#####}` |
| **Submit** | `POST /register/agent` | Status = `submitted` → auto-enqueued |

On submit:

1. All required documents validated
2. Reference code assigned (e.g. `AG-2026-00001`)
3. A **Data Entry Queue** item is created automatically
4. Registration status moves to **`in_data_entry`**

If the submitter is a Data Entry Officer, the queue item is **self-assigned** to them.

---

## Phase 3 — Data Entry (External CBE System)

This phase happens partly **outside Minu** (CBE portal) and partly **inside Minu** (queue tracking).

### Step 3a — Admin distributes documents

**Who:** Admin (or Supervisor with distribute permission)  
**Route:** `/entry-queue/distribute`

- Round-robin assignment across active Data Entry Officers
- Or manual assign per item: `POST /entry-queue/{id}/assign`

Queue item must be:

- Linked to a sales registration
- Status = **To Do**
- Not yet assigned

### Step 3b — Data Entry Officer processes item

**Route:** `/entry-queue` (Data Entry Queue)

| Queue status | Action | Who |
|--------------|--------|-----|
| **To Do** → **In Progress** | Start work | Assigned DE officer |
| **In Progress** → **Submitted** | Enter CBE short code | Assigned DE officer |
| **In Progress** → **Invalid** | Mark invalid + reason | Assigned DE officer |
| **In Progress** → **To Do** | Release back to queue | Officer or Admin |

**On submit**, the officer must enter a **CBE agent short code**:

- Must be in configured range (default **405900 – 405924**)
- Must be unique (not already used on another registration or queue submission)
- Stored as `external_reference` on queue item and `cbe_short_code` on registration
- For agents, also updates `parent_short_code` on the registration

**Registration status after successful submit:** `completed` (label: **Data Entry Complete**)

**Quota monitoring:**

- System tracks used vs available short codes in the range
- Admins are notified when available codes drop below threshold (default 10)

### Correction loop (invalid registration)

If DE marks item **Invalid**:

1. Registration → `returned_for_correction`
2. Admin notifies sales: `POST /entry-queue/{id}/notify-sales`
3. Sales re-opens form via `?correction={id}`, fixes data/docs, resubmits
4. Queue item resets to **To Do** (unassigned) and re-enters the pipeline

---

## Phase 4 — Register Operator

**Who:** Data Entry Officer (assigned to that registration) or Admin  
**Route:** `/operators` → `/operators/{registration}`  
**Controller:** `RegistrationOperatorController`

**Prerequisite:** The registration's queue item must be **Submitted**.

### Operator form fields

| Field | Validation |
|-------|------------|
| First name | Required |
| Last name | Required |
| Phone number | Required, 9–20 chars |
| Age | 18–100 |
| Sex | Male / Female |

### Auto-generated operator credentials

(`RegistrationOperatorService`)

| Field | Pattern | Example (Abebe, phone …5678) |
|-------|---------|------------------------------|
| **Operator code** | `{FIRSTNAME}{last 2 phone digits}` | `ABEBE78` |
| **Username** | `{FIRSTNAME}AR` | `ABEBEAR` |

Duplicates get a numeric suffix (`ABEBE781`, `ABEBEAR1`, etc.).

The DE officer uses these credentials when creating the operator in the **external CBE system**, referencing:

- Agent ID documents (`id_front`, `id_back`)
- Agent phone numbers from the registration

### Status after operator creation

When the first operator is created on an **agent** registration:

- Registration status → **`activation_pending`**
- Message: *"Operator created — waiting for sales to activate the agent."*

If data entry completes but **no operator exists**, the UI shows:

- Status label: **Incomplete — No Operator**
- Underlying status remains `completed`

---

## Phase 5 — Activation

**Who:** The **Sales rep who submitted the agent** (or Admin)  
**Route:** `/registrations/{registration}` → `POST /registrations/{registration}/operators/{operator}/activate`

### Activation rules

1. Only **agent** registrations have operators to activate
2. Operator must not already be activated
3. Only the **owning sales rep** (or Admin) can activate
4. Each operator is activated individually

**On each activation:**

- `activated_at` and `activated_by` are set on the operator
- Registration stays **`activation_pending`** until **all** operators are activated

**When the last operator is activated:**

- Registration status → **`activated`**
- `activated_at` is set on the registration
- Agent registration is **complete** (`isAgentRegistrationComplete()` = true)

### Multi-operator agents

If an agent has multiple operators, sales must activate **every** operator before the agent reaches **Activated** status.

---

## Merchant Registration Branch

Merchants follow the same **staff → submit → data entry** pipeline but **do not** go through operator setup or sales activation.

```mermaid
flowchart LR
    M1[Sales submits merchant form] --> M2[Data Entry Queue]
    M2 --> M3[DE submits CBE short code]
    M3 --> M4[Registration: Data Entry Complete]
    M4 --> M5[Optional: DE creates operator]
    M5 --> M6[Done — no activation step]
```

### How merchant differs from agent

| Aspect | Agent | Merchant |
|--------|-------|----------|
| Reference prefix | `AG-{YEAR}-{#####}` | `MR-{YEAR}-{#####}` |
| Short code field on form | Parent short code | Agent short code |
| TIN number | Required, unique | Not collected |
| Owner name / city | Required | Not collected |
| Kebele / business type | Not collected | Required |
| Operator activation | Required (sales activates) | Not applicable |
| Final complete status | `activated` | `completed` (+ operator if created) |

### Merchant form fields

| Field | Required | Notes |
|-------|----------|-------|
| Registration date | Yes | |
| Sales name / phone | Yes | Pre-filled from logged-in user |
| Agent short code | Yes | Defaults to `SUBAGENT_SHORT_CODE` |
| Agent name | No | Optional |
| Region | Yes | |
| Business type | Yes | From `SalesBusinessType` enum |
| Organization name | Yes | |
| Trade licence number | Yes | |
| Kebele | Yes | |
| Phone number | Yes | Merchant contact |

### Required documents (merchant)

| Document key | Label |
|--------------|-------|
| `trade_licence` | Merchant Trade Licence |
| `owner_id_image` | Trade Licence Owner ID |
| `contract_page1` | Contract — Page 1 |
| `contract_page5` | Contract — Page 5 (signature page) |

### Draft vs submit

| Action | Route | Result |
|--------|-------|--------|
| **Save draft** | `POST /register/merchant/draft` | Status = `draft`, reference `MR-{YEAR}-{#####}` |
| **Submit** | `POST /register/merchant` | Enqueued → `in_data_entry` |

### Data entry outcome for merchants

When DE submits a short code for a merchant:

- `cbe_short_code` and `agent_code` are updated on the registration
- Status → **`completed`**
- No transition to `activation_pending`

Operators **can** still be created for merchants (DE uses `owner_id_image` as reference document), but creating an operator does **not** trigger activation workflow for merchants.

---

## Status Reference

### Sales registration statuses

| Status | Label | Meaning |
|--------|-------|---------|
| `draft` | Draft | Saved but not submitted |
| `submitted` | Submitted | Just submitted (brief; quickly moves to data entry) |
| `in_data_entry` | In Data Entry | In queue, awaiting or being processed |
| `completed` | Data Entry Complete | CBE short code assigned; operator may still be missing |
| `activation_pending` | Activation Pending | Operator(s) exist; awaiting sales activation (agents only) |
| `activated` | Activated | All operators activated — agent flow complete |
| `returned_for_correction` | Needs Correction | Sent back from invalid data entry |

### Data entry queue statuses

| Status | Label |
|--------|-------|
| `todo` | To Do |
| `doing` | In Progress |
| `submitted` | Submitted |
| `invalid` | Invalid |

---

## End-to-End Timeline (Happy Path — Agent)

| Step | Actor | Action | System state |
|------|-------|--------|--------------|
| 1 | Admin | Create Area Sales Manager with geography | ASM account active |
| 2 | Area Sales Manager | Register Sales staff + contract | Sales account with credentials |
| 3 | Sales | Log in | Session active |
| 4 | Sales | Fill agent form + upload docs + submit | `AG-2026-00001`, queue item created |
| 5 | Admin | Distribute queue (round-robin) | Item assigned to DE officer |
| 6 | DE Officer | Start → enter in CBE portal → submit short code e.g. `405901` | Registration `completed` |
| 7 | DE Officer | Create operator (Abebe, credentials generated) | Registration `activation_pending` |
| 8 | Sales | Open registration detail → Activate operator | Registration `activated` |

---

## Key Routes Quick Reference

| Step | URL | Route name |
|------|-----|------------|
| Register staff (quick) | `/employees/sales/create` | `employees.sales.create` |
| Register staff (admin) | `/employees/create` | `employees.create` |
| Register agent / merchant | `/register` | `sales.register` |
| My drafts | `/registrations/drafts` | `sales.registrations.drafts` |
| All registrations | `/registrations` | `sales.registrations.index` |
| Distribute queue | `/entry-queue/distribute` | `entry-queue.distribute` |
| Data entry queue | `/entry-queue` | `entry-queue.index` |
| Operator setup list | `/operators` | `operators.index` |
| Create operator | `/operators/{registration}` | `operators.show` |
| Activate operator | `/registrations/{registration}` | `sales.registrations.show` |

---

## Permissions Summary

| Action | Admin | Supervisor | Sales Manager | Sales | DE Officer |
|--------|:-----:|:----------:|:-------------:|:-----:|:----------:|
| Create full employee | ✓ | ✗ | ✗ | ✗ | ✗ |
| Register staff (quick) | ✓ | ✗ | ✓ (Sales only) | ✗ | ✗ |
| Register agent / merchant | ✓ | ✓ | ✗ | ✓ | ✓ |
| Distribute queue | ✓ | ✓* | ✗ | ✗ | ✗ |
| Submit CBE short code | ✓ | ✓* | ✗ | ✗ | ✓ (assigned) |
| Create operator | ✓ | ✗ | ✗ | ✗ | ✓ (assigned) |
| Activate operator | ✓ | ✗ | ✗ | ✓ (own agents) | ✗ |

\*Supervisor permissions depend on policy grants for queue distribution.

---

## Configuration (`.env`)

| Variable | Purpose | Default |
|----------|---------|---------|
| `SUBAGENT_SHORT_CODE` | Parent short code pre-filled on agent form | `892989` |
| `SHORT_CODE_RANGE_MIN` | Min CBE agent short code | `405900` |
| `SHORT_CODE_RANGE_MAX` | Max CBE agent short code | `405924` |
| `SHORT_CODE_LOW_QUOTA_THRESHOLD` | Admin alert when codes run low | `10` |

See `.env.example` for all available settings.

---

## Completion Criteria

### Agent registration is fully complete when:

1. Data entry is submitted with a valid unique CBE short code
2. At least one operator has been created
3. **Every** operator has been activated by the owning sales rep

Until all three are true, the agent remains in an intermediate state (`completed`, `activation_pending`, or **Incomplete — No Operator**).

### Merchant registration is complete when:

1. Data entry is submitted with a valid unique CBE short code
2. Registration status is **`completed`**

Operator creation for merchants is optional and does not require a separate activation step.
