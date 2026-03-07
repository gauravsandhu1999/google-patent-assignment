<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Patent Entity
 *
 * @property string|null $id
 * @property string|null $title
 * @property string|null $assignee
 * @property string|null $inventor_author
 * @property \Cake\I18n\DateTime|null $priority_date
 * @property \Cake\I18n\DateTime|null $filing_date
 * @property \Cake\I18n\DateTime|null $publication_date
 * @property \Cake\I18n\DateTime|null $grant_date
 * @property string|null $result_link
 * @property string|null $figure_link
 */
class Patent extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'id' => true,
        'title' => true,
        'assignee' => true,
        'inventor_author' => true,
        'priority_date' => true,
        'filing_date' => true,
        'publication_date' => true,
        'grant_date' => true,
        'result_link' => true,
        'figure_link' => true,
    ];
}
