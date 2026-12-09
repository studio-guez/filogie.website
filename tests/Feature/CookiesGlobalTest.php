<?php

namespace Tests\Feature;

use Statamic\Facades\GlobalSet;
use Statamic\Facades\Role;
use Tests\TestCase;

class CookiesGlobalTest extends TestCase
{
    private const REQUIRED_FIELDS = [
        'label',
        'text',
        'privacy_link_label',
        'privacy_link',
        'refuse_label',
        'accept_label',
        'manage_label',
    ];

    public function test_cookies_global_set_exposes_all_banner_fields_as_required(): void
    {
        $set = GlobalSet::findByHandle('cookies');

        $this->assertNotNull($set, 'The "cookies" global set is missing.');

        $blueprint = $set->blueprint();

        foreach (self::REQUIRED_FIELDS as $handle) {
            $field = $blueprint->field($handle);

            $this->assertNotNull($field, "Field \"{$handle}\" is missing from the cookies blueprint.");
            $this->assertContains('required', $field->rules()[$handle], "Field \"{$handle}\" must be required.");
        }

        $this->assertSame('link', $blueprint->field('privacy_link')->type());
    }

    public function test_admin_role_can_edit_the_cookies_global(): void
    {
        $this->assertTrue(Role::find('admin')->hasPermission('edit cookies globals'));
    }
}
