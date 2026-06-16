<?php
use CRM_Membershipcard_ExtensionUtil as E;

return [
  'name' => 'MembershipCardTemplate',
  'table' => 'civicrm_membership_card_template',
  'class' => 'CRM_Membershipcard_DAO_MembershipCardTemplate',
  'getInfo' => fn() => [
    'title' => E::ts('Membership Card Template'),
    'title_plural' => E::ts('Membership Card Templates'),
    'description' => E::ts('FIXME'),
    'log' => TRUE,
  ],
  'getFields' => fn() => [
    'id' => [
      'title' => E::ts('ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Unique MembershipCardTemplate ID'),
      'primary_key' => TRUE,
      'auto_increment' => TRUE,
    ],
    'name' => [
      'title' => E::ts('Name'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'required' => TRUE,
      'description' => E::ts('Template name'),
      'usage' => [
        'import',
        'export',
        'duplicate_matching',
      ],
    ],
    'description' => [
      'title' => E::ts('Description'),
      'sql_type' => 'text',
      'input_type' => 'TextArea',
      'description' => E::ts('Template description'),
      'usage' => [
        'import',
        'export',
        'duplicate_matching',
      ],
      'input_attrs' => [
        'rows' => 4,
        'cols' => 60,
      ],
    ],
    'card_width' => [
      'title' => E::ts('Card Width'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'description' => E::ts('Card width in pixels'),
      'default' => 350,
    ],
    'card_height' => [
      'title' => E::ts('Card Height'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'description' => E::ts('Card height in pixels'),
      'default' => 220,
    ],
    'front_background_color' => [
      'title' => E::ts('Front Background color'),
      'sql_type' => 'varchar(7)',
      'input_type' => 'Text',
      'description' => E::ts('Front Background color'),
      'default' => '#ffffff',
      'usage' => [
        'import',
        'export',
        'duplicate_matching',
      ],
    ],
    'back_background_color' => [
      'title' => E::ts('Back Background color'),
      'sql_type' => 'varchar(7)',
      'input_type' => 'Text',
      'description' => E::ts('Back Background color'),
      'default' => '#ffffff',
      'usage' => [
        'import',
        'export',
        'duplicate_matching',
      ],
    ],
    'front_background_image' => [
      'title' => E::ts('Front Background image'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'description' => E::ts('Front Background image'),
      'usage' => [
        'import',
        'export',
        'duplicate_matching',
      ],
    ],
    'back_background_image' => [
      'title' => E::ts('Back Background image'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'description' => E::ts('Back Background image'),
      'usage' => [
        'import',
        'export',
        'duplicate_matching',
      ],
    ],
    'front_elements' => [
      'title' => E::ts('Front Elements'),
      'sql_type' => 'longtext',
      'input_type' => 'TextArea',
      'description' => E::ts('JSON data for card elements'),
      'usage' => [
        'import',
        'export',
        'duplicate_matching',
      ],
      'input_attrs' => [
        'rows' => 4,
        'cols' => 60,
      ],
    ],
    'back_elements' => [
      'title' => E::ts('Back Elements'),
      'sql_type' => 'longtext',
      'input_type' => 'TextArea',
      'description' => E::ts('JSON data for card elements'),
      'usage' => [
        'import',
        'export',
        'duplicate_matching',
      ],
      'input_attrs' => [
        'rows' => 4,
        'cols' => 60,
      ],
    ],
    'is_dual_sided' => [
      'title' => E::ts('Is Dual Sided'),
      'sql_type' => 'boolean',
      'input_type' => 'CheckBox',
      'description' => E::ts('Whether template supports both sides'),
      'default' => FALSE,
      'usage' => ['export'],
    ],
    'is_active' => [
      'title' => E::ts('Is Active'),
      'sql_type' => 'boolean',
      'input_type' => 'CheckBox',
      'description' => E::ts('Is template active'),
      'default' => TRUE,
      'usage' => ['export'],
    ],
    'created_date' => [
      'title' => E::ts('Created Date'),
      'sql_type' => 'timestamp',
      'input_type' => 'Select Date',
      'description' => E::ts('When template was created'),
      'default' => 'CURRENT_TIMESTAMP',
      'usage' => [
        'import',
        'export',
        'duplicate_matching',
      ],
      'input_attrs' => [
        'format_type' => 'activityDateTime',
        'label' => E::ts('Created Date'),
      ],
    ],
    'modified_date' => [
      'title' => E::ts('Modified Date'),
      'sql_type' => 'datetime',
      'input_type' => 'Select Date',
      'description' => E::ts('When template was modified'),
      'default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
      'usage' => [
        'import',
        'export',
        'duplicate_matching',
      ],
      'input_attrs' => [
        'format_type' => 'activityDateTime',
      ],
    ],
  ],
];
