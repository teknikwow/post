<?php

use App\Models\AdminUserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AdminUserPhoneTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh   = true;

    public function testNewAdminPhoneIsSavedAndShownAsWhatsAppLink(): void
    {
        $this->withRoutes([
            ['POST', 'admin/users/save', 'Admin::saveUser'],
            ['GET', 'admin/users', 'Admin::users'],
        ]);
        $this->withSession([
            'admin_id'   => 99,
            'admin_name' => 'Admin Utama',
        ]);

        $params = [
            'id'       => '0',
            'name'     => 'Admin Baru',
            'email'    => 'admin-baru@example.com',
            'phone'    => '+62 812-3456-7890',
            'password' => 'password-admin-baru',
        ];
        $params[csrf_token()] = csrf_hash();
        $saveResponse = $this->post('admin/users/save', $params);
        $saveResponse->assertRedirect();

        $user = (new AdminUserModel())->where('email', 'admin-baru@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('+62 812-3456-7890', $user['phone']);

        $usersPage = $this->get('admin/users');
        $usersPage->assertOK();
        $this->assertStringContainsString('https://wa.me/6281234567890', $usersPage->response()->getBody());
        $usersPage->assertSee('+62 812-3456-7890');
    }

    public function testNewAdminRequiresAValidWhatsAppPhoneNumber(): void
    {
        $this->withRoutes([
            ['POST', 'admin/users/save', 'Admin::saveUser'],
        ]);
        $this->withSession(['admin_id' => 99]);

        $params = [
            'id'       => '0',
            'name'     => 'Admin Baru',
            'email'    => 'admin-baru@example.com',
            'phone'    => 'abc',
            'password' => 'password-admin-baru',
        ];
        $params[csrf_token()] = csrf_hash();
        $response = $this->post('admin/users/save', $params);

        $response->assertRedirect();
        $this->assertNull((new AdminUserModel())->where('email', 'admin-baru@example.com')->first());
        $this->assertSame(0, (new AdminUserModel())->countAllResults());
    }
}
