<?php
declare(strict_types=1);

namespace MageOS\AdminUserTimeZone\Plugin;

use Magento\Framework\Registry;
use Magento\User\Block\User\Edit\Tab\Main;

class AdminUserFormPlugin
{
    public function __construct(
        private readonly Registry $registry,
    ) {}

    public function afterGetForm(Main $subject, $result)
    {
        if (!$result)
            return $result;

        $fieldset = $result->getElement('base_fieldset');
        if (!$fieldset || $result->getElement('timezone'))
            return $result;

        $timezones = ['' => __('-- Use Default --')];
        foreach (\DateTimeZone::listIdentifiers() as $tz)
            $timezones[$tz] = $tz;

        $fieldset->addField('timezone', 'select', [
            'name'     => 'timezone',
            'label'    => __('Timezone'),
            'title'    => __('Timezone'),
            'required' => false,
            'values'   => $timezones,
        ]);

        $user = $this->registry->registry('permissions_user');
        if ($user && $user->getData('timezone'))
            $result->getElement('timezone')->setValue($user->getData('timezone'));

        return $result;
    }
}
