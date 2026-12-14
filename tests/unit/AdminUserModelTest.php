<?php

use App\Models\AdminUserModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class AdminUserModelTest extends CIUnitTestCase
{
    public function testPostgreSqlBooleanFalseDoesNotRequirePasswordChange(): void
    {
        $this->assertFalse(AdminUserModel::requiresPasswordChange('f'));
        $this->assertFalse(AdminUserModel::requiresPasswordChange('false'));
        $this->assertFalse(AdminUserModel::requiresPasswordChange('0'));
        $this->assertFalse(AdminUserModel::requiresPasswordChange(0));
        $this->assertFalse(AdminUserModel::requiresPasswordChange(false));
    }

    public function testPostgreSqlBooleanTrueRequiresPasswordChange(): void
    {
        $this->assertTrue(AdminUserModel::requiresPasswordChange('t'));
        $this->assertTrue(AdminUserModel::requiresPasswordChange('true'));
        $this->assertTrue(AdminUserModel::requiresPasswordChange('1'));
        $this->assertTrue(AdminUserModel::requiresPasswordChange(1));
        $this->assertTrue(AdminUserModel::requiresPasswordChange(true));
    }
}
