<?php

namespace App\Data;

class RoleHasPermission
{
    public static function get()
    {
        return [
            (object) [
                'role' => 'USER',
                'modules' => [
                    (object) [
                        'name' => 'user',
                        'permissions' => [
                            'create_user',
                            'view_user',
                            'update_user',
                        ],
                    ],
                    (object) [
                        'name' => 'company',
                        'permissions' => [
                            'view_company',
                        ],
                    ],
                    (object) [
                        'name' => 'branch',
                        'permissions' => [
                            'view_branch',
                        ],
                    ],
                    (object) [
                        'name' => 'department',
                        'permissions' => [
                            'view_department',
                        ],
                    ],
                    (object) [
                        'name' => 'position',
                        'permissions' => [
                            'view_position',
                        ],
                    ],
                    (object) [
                        'name' => 'employee',
                        'permissions' => [
                            'view_employee',
                        ],
                    ],
                ],
            ],

            (object) [
                'role' => 'IT_ADMIN',
                'modules' => [
                    (object) [
                        'name' => 'user',
                        'permissions' => [
                            'create_user',
                            'view_user',
                            'update_user',
                            'delete_user',
                        ],
                    ],
                    (object) [
                        'name' => 'company',
                        'permissions' => [
                            'create_company',
                            'view_company',
                            'update_company',
                            'delete_company',
                            'view_company_branches',
                            'view_company_departments',
                            'view_company_employees',
                            'view_company_positions',

                        ],
                    ],

                    (object) [
                        'name' => 'user_company_access',
                        'permissions' => [
                            'view_user_company_access',
                            'create_user_company_access',
                            'update_user_company_access',
                            'delete_user_company_access',
                        ],
                    ],
                    (object) [
                        'name' => 'user_company_role',
                        'permissions' => [
                            'view_user_company_role',
                            'create_user_company_role',
                            'update_user_company_role',
                            'delete_user_company_role',
                        ],
                    ],
                    (object) [
                        'name' => 'role',
                        'permissions' => [
                            'view_role',
                            'create_role',
                            'update_role',
                            'delete_role',
                        ],
                    ],
                    (object) [
                        'name' => 'permission',
                        'permissions' => [
                            'view_permission',
                            'create_permission',
                            'update_permission',
                            'delete_permission',
                        ],
                    ],
                    (object) [
                        'name' => 'role_permission',
                        'permissions' => [
                            'view_role_permission',
                            'create_role_permission',
                            'update_role_permission',
                            'delete_role_permission',
                        ],
                    ],
                    (object) [
                        'name' => 'upload',
                        'permissions' => [
                            'upload_file',
                            'delete_file',
                        ],
                    ],

                ],
            ],

            (object) [
                'role' => 'HR_ADMIN',
                'modules' => [
                    (object) [
                        'name' => 'user',
                        'permissions' => [
                            'create_user',
                            'view_user',
                            'update_user',
                            'delete_user',
                        ],
                    ],
                    (object) [
                        'name' => 'company',
                        'permissions' => [
                            'view_company',
                            'view_company_branches',
                            'view_company_departments',
                            'view_company_employees',
                            'view_company_positions',
                        ],
                    ],
                    (object) [
                        'name' => 'branch',
                        'permissions' => [
                            'create_branch',
                            'view_branch',
                            'update_branch',
                            'delete_branch',
                            'view_branch_departments',
                            'view_branch_employees',
                            'view_branch_positions',
                        ],
                    ],
                    (object) [
                        'name' => 'department',
                        'permissions' => [
                            'create_department',
                            'view_department',
                            'update_department',
                            'delete_department',
                            'view_department_employees',
                            'view_department_positions',

                        ],
                    ],
                    (object) [
                        'name' => 'position',
                        'permissions' => [
                            'create_position',
                            'view_position',
                            'update_position',
                            'delete_position',
                            'view_position_employees',
                        ],
                    ],
                    (object) [
                        'name' => 'employee',
                        'permissions' => [
                            'view_employee',
                            'create_employee',
                            'update_employee',
                            'delete_employee',
                        ],
                    ],
                    (object) [
                        'name' => 'upload',
                        'permissions' => [
                            'upload_file',
                            'delete_file',
                        ],
                    ],
                    (object) [
                        'name' => 'personal_information',
                        'permissions' => [
                            'create_user_personal_information',
                            'view_user_personal_information',
                            'update_user_personal_information',
                        ],
                    ],
                    (object) [
                        'name' => 'education',
                        'permissions' => [
                            'create_user_education',
                            'view_user_education',
                            'update_user_education',
                            'delete_user_education',
                        ],
                    ],
                    (object) [
                        'name' => 'work_experience',
                        'permissions' => [
                            'create_user_work_experience',
                            'view_user_work_experience',
                            'update_user_work_experience',
                            'delete_user_work_experience',
                        ],
                    ],
                ],
            ],
        ];

    }
}
