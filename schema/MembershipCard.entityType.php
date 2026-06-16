<?php
use CRM_Membershipcard_ExtensionUtil as E;

return [
  'name' => 'MembershipCard',
  'table' => 'civicrm_membership_card',
  'class' => 'CRM_Membershipcard_DAO_MembershipCard',
  'getInfo' => fn() => [
    'title' => E::ts('Membership Card'),
    'title_plural' => E::ts('Membership Cards'),
    'description' => E::ts('FIXME'),
    'log' => TRUE,
  ],
  'getFields' => fn() => [
    'id' => [
      'title' => E::ts('ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Unique MembershipCard ID'),
      'primary_key' => TRUE,
      'auto_increment' => TRUE,
    ],
    'membership_id' => [
      'title' => E::ts('Membership ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'EntityRef',
      'description' => E::ts('FK to civicrm_membership'),
      'entity_reference' => [
        'entity' => 'Membership',
        'key' => 'id',
        'on_delete' => 'CASCADE',
      ],
    ],
    'template_id' => [
      'title' => E::ts('Template ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'EntityRef',
      'description' => E::ts('FK to civicrm_membership_card_template'),
      'entity_reference' => [
        'entity' => 'MembershipCardTemplate',
        'key' => 'id',
        'on_delete' => 'CASCADE',
      ],
    ],
    'front_card_data' => [
      'title' => E::ts('Front Card Data'),
      'sql_type' => 'longtext',
      'input_type' => 'TextArea',
      'description' => E::ts('Generated card data for front'),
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
    'back_card_data' => [
      'title' => E::ts('Back Card Data'),
      'sql_type' => 'longtext',
      'input_type' => 'TextArea',
      'description' => E::ts('Generated card data for back'),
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
    'qr_code' => [
      'title' => E::ts('QR Code'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'required' => TRUE,
      'description' => E::ts('QR code data'),
      'usage' => [
        'import',
        'export',
        'duplicate_matching',
      ],
    ],
    'barcode' => [
      'title' => E::ts('Bar Code'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'required' => TRUE,
      'description' => E::ts('Bar code data'),
      'usage' => [
        'import',
        'export',
        'duplicate_matching',
      ],
    ],
    'created_date' => [
      'title' => E::ts('Created Date'),
      'sql_type' => 'timestamp',
      'input_type' => 'Select Date',
      'description' => E::ts('When card was created'),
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
      'description' => E::ts('When card was modified'),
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
