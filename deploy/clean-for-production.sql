-- Production cleanup for arcaneplcs.com
-- Keeps reference lookups (regions, branches, etc.) and EYERUSALEMTA as sole admin.
-- Run in phpMyAdmin after selecting database: arcanegx_arcane

SET FOREIGN_KEY_CHECKS = 0;

DELETE FROM registration_operators;
DELETE FROM sales_registration_documents;
DELETE FROM data_entry_queue;
DELETE FROM application_comments;
DELETE FROM application_statuses;
DELETE FROM merchant_documents;
DELETE FROM merchant_operators;
DELETE FROM merchant_bank_accounts;
DELETE FROM merchant_addresses;
DELETE FROM merchants;
DELETE FROM field_record_attachments;
DELETE FROM field_records;
DELETE FROM documents;
DELETE FROM tasks;
DELETE FROM audit_logs;
DELETE FROM notifications;
DELETE FROM import_batches;
DELETE FROM personal_access_tokens;
DELETE FROM sessions;
DELETE FROM password_reset_tokens;
DELETE FROM sales_registrations;
DELETE FROM jobs;
DELETE FROM job_batches;
DELETE FROM failed_jobs;
DELETE FROM cache;
DELETE FROM cache_locks;

DELETE FROM users WHERE username != 'EYERUSALEMTA';

UPDATE users
SET role = 'admin',
    deleted_at = NULL,
    email = 'eyerusalemta@arcaneplcs.com'
WHERE username = 'EYERUSALEMTA';

SET FOREIGN_KEY_CHECKS = 1;
