<?php

/**
 * DAOs provide an OOP-style facade for reading and writing database records.
 *
 * DAOs are a primary source for metadata in older versions of CiviCRM (<5.74)
 * and are required for some subsystems (such as APIv3).
 *
 * This stub provides compatibility. It is not intended to be modified in a
 * substantive way. Property annotations may be added, but are not required.
 * @property string $id
 * @property string $membership_id
 * @property string $template_id
 * @property string $front_card_data
 * @property string $back_card_data
 * @property string $qr_code
 * @property string $barcode
 * @property string $created_date
 * @property string $modified_date
 */
class CRM_Membershipcard_DAO_MembershipCard extends CRM_Membershipcard_DAO_Base {

  /**
   * Required by older versions of CiviCRM (<5.74).
   * @var string
   */
  public static $_tableName = 'civicrm_membership_card';

}
