<?php

namespace App\Enums;

enum AuditAction: string
{
    case Created = 'created';
    case Updated = 'updated';
    case Deleted = 'deleted';
    case Login = 'login';
    case Logout = 'logout';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Imported = 'imported';
    case Exported = 'exported';
}
