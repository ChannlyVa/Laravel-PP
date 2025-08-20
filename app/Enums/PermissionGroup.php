<?php

namespace App\Enums;

enum PermissionGroup: int
{
    case User = 1;
    case Role = 2;
    case Category = 3;
    case Article = 4;
    case Dashboard = 5;

    public function label(): string
    {
        return match ($this) {
            self::User => 'Users',
            self::Role => 'Roles',
            self::Category => 'Categories',
            self::Article => 'Articles',
            self::Dashboard => 'Dashboards',
        };
    }
}
