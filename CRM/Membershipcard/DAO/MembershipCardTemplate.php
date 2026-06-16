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
 * @property string $name
 * @property string $description
 * @property string $card_width
 * @property string $card_height
 * @property string $front_background_color
 * @property string $back_background_color
 * @property string $front_background_image
 * @property string $back_background_image
 * @property string $front_elements
 * @property string $back_elements
 * @property bool|string $is_dual_sided
 * @property bool|string $is_active
 * @property string $created_date
 * @property string $modified_date
 */
class CRM_Membershipcard_DAO_MembershipCardTemplate extends CRM_Membershipcard_DAO_Base {

  /**
   * Required by older versions of CiviCRM (<5.74).
   * @var string
   */
  public static $_tableName = 'civicrm_membership_card_template';

}
