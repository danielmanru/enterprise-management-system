<?php

namespace App\Data;

class DepartmentData
{
    public static function get()
    {
        return [
            (object) [
                'code' => 'HR',
                'name' => 'Human Resource',
                'positions' => [
                    'HR Manager',
                    'HR Officer',
                    'Recruiter',
                ],
                'sub_departments' => [
                    (object) [
                        'code' => 'HR-REC',
                        'name' => 'Recruitment',
                        'positions' => [
                            'Recruitment Lead',
                            'Talent Acquisition',
                        ],
                    ],
                    (object) [
                        'code' => 'HR-PAY',
                        'name' => 'Payroll & Benefit',
                        'positions' => [
                            'Payroll Officer',
                            'Compensation Analyst',
                        ],
                    ],
                ],
            ],

            (object) [
                'code' => 'FIN',
                'name' => 'Finance',
                'positions' => [
                    'Finance Manager',
                    'Accountant',
                    'Cashier',
                ],
                'sub_departments' => [
                    (object) [
                        'code' => 'FIN-ACC',
                        'name' => 'Accounting',
                        'positions' => [
                            'Senior Accountant',
                            'Junior Accountant',
                        ],
                    ],
                    (object) [
                        'code' => 'FIN-TAX',
                        'name' => 'Tax',
                        'positions' => [
                            'Tax Officer',
                            'Tax Analyst',
                        ],
                    ],
                ],
            ],

            (object) [
                'code' => 'MKT',
                'name' => 'Marketing',
                'positions' => [
                    'Marketing Manager',
                    'Content Specialist',
                    'SEO Analyst',
                ],
                'sub_departments' => [
                    (object) [
                        'code' => 'MKT-DIG',
                        'name' => 'Digital Marketing',
                        'positions' => [
                            'Digital Marketer',
                            'Ads Specialist',
                        ],
                    ],
                    (object) [
                        'code' => 'MKT-BRD',
                        'name' => 'Branding',
                        'positions' => [
                            'Brand Strategist',
                            'Creative Lead',
                        ],
                    ],
                ],
            ],

            (object) [
                'code' => 'IT',
                'name' => 'Information Technology',
                'positions' => [
                    'IT Manager',
                    'Backend Developer',
                    'Frontend Developer',
                ],
                'sub_departments' => [
                    (object) [
                        'code' => 'IT-DEV',
                        'name' => 'Development',
                        'positions' => [
                            'Backend Engineer',
                            'Frontend Engineer',
                            'Fullstack Developer',
                        ],
                    ],
                    (object) [
                        'code' => 'IT-INF',
                        'name' => 'Infrastructure',
                        'positions' => [
                            'DevOps Engineer',
                            'System Administrator',
                        ],
                    ],
                ],
            ],

            (object) [
                'code' => 'OPS',
                'name' => 'Operations',
                'positions' => [
                    'Operations Manager',
                    'Supervisor',
                    'Operator',
                ],
                'sub_departments' => [
                    (object) [
                        'code' => 'OPS-WH',
                        'name' => 'Warehouse',
                        'positions' => [
                            'Warehouse Supervisor',
                            'Warehouse Staff',
                        ],
                    ],
                    (object) [
                        'code' => 'OPS-LOG',
                        'name' => 'Logistics',
                        'positions' => [
                            'Logistics Coordinator',
                            'Driver',
                        ],
                    ],
                ],
            ],

            (object) [
                'code' => 'SAL',
                'name' => 'Sales',
                'positions' => [
                    'Sales Manager',
                    'Sales Representative',
                    'Customer Success',
                ],
                'sub_departments' => [
                    (object) [
                        'code' => 'SAL-ENT',
                        'name' => 'Enterprise Sales',
                        'positions' => [
                            'Enterprise Account Manager',
                        ],
                    ],
                    (object) [
                        'code' => 'SAL-RET',
                        'name' => 'Retail Sales',
                        'positions' => [
                            'Retail Sales Officer',
                        ],
                    ],
                ],
            ],

            (object) [
                'code' => 'LEG',
                'name' => 'Legal',
                'positions' => [
                    'Legal Manager',
                    'Paralegal',
                    'Compliance Officer',
                ],
                'sub_departments' => [
                    (object) [
                        'code' => 'LEG-COM',
                        'name' => 'Compliance',
                        'positions' => [
                            'Compliance Specialist',
                        ],
                    ],
                    (object) [
                        'code' => 'LEG-CON',
                        'name' => 'Contract',
                        'positions' => [
                            'Contract Officer',
                        ],
                    ],
                ],
            ],

            (object) [
                'code' => 'RND',
                'name' => 'Research & Development',
                'positions' => [
                    'R&D Manager',
                    'Product Designer',
                    'Analyst',
                ],
                'sub_departments' => [
                    (object) [
                        'code' => 'RND-PROD',
                        'name' => 'Product Research',
                        'positions' => [
                            'Product Researcher',
                            'UX Researcher',
                        ],
                    ],
                    (object) [
                        'code' => 'RND-DATA',
                        'name' => 'Data Analysis',
                        'positions' => [
                            'Data Analyst',
                            'Business Intelligence',
                        ],
                    ],
                ],
            ],
        ];
    }
}
