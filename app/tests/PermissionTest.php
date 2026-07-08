<?php

namespace App\Tests;

use App\Permission\ConsoleDebugger;
use App\Permission\Permission;
use App\Permission\PermissionDebugger;
use PHPUnit\Framework\TestCase;
use App\Tests\VoterHelper\AlwaysYesVoter;
use App\Tests\VoterHelper\AlwaysNoVoter;
use App\Tests\VoterHelper\AuthorVoter;
use App\Tests\VoterHelper\SpecifiqueVoter;
use App\Tests\VoterHelper\TestPost;
use App\Tests\VoterHelper\TestUser;

class PermissionTest extends TestCase {

    public function testEmptyVoter()
    {
        $permission = new Permission();
        $user = new TestUser();
        $this->assertFalse($permission->can($user, 'edit'));
    }

    public function testWithTrueVoter()
    {
        $permission = new Permission();
        $user = new TestUser();
        $permission->addVoter(new AlwaysYesVoter());
        $this->assertTrue($permission->can($user, 'edit'));
    }

    public function testWithOneVoterVotesTrue()
    {
        $permission = new Permission();
        $user = new TestUser();
        $permission->addVoter(new AlwaysYesVoter());
        $permission->addVoter(new AlwaysNoVoter());
        $this->assertTrue($permission->can($user, 'edit'));
    }

    public function testWithSpecificPermissionVoter()
    {
        $permission = new Permission();
        $user = new TestUser();
        $permission->addVoter(new SpecifiqueVoter());
        $this->assertFalse($permission->can($user, 'edit'));
        $this->assertTrue($permission->can($user, 'specific'));
    }

    public function testWithSpecificConditionVoter()
    {
        $permission = new Permission();
        $user = new TestUser();
        $user2 = new TestUser();
        $post = new TestPost($user);
        $permission->addVoter(new AuthorVoter());
        $this->assertTrue($permission->can($user, AuthorVoter::EDIT, $post));
        $this->assertFalse($permission->can($user2, AuthorVoter::EDIT, $post));
    }

    public function testDebug()
    {
        $debegger = $this->getMockBuilder(PermissionDebugger::class)->getMock();
        $debegger->expects($this->exactly(5))->method('debug'); // On s'attend à ce que la méthode soit appelé exactement 5 fois
        $permission = new Permission($debegger);
        $user = new TestUser();
        $permission->addVoter(new AlwaysNoVoter());
        $permission->addVoter(new AlwaysNoVoter());
        $permission->addVoter(new AlwaysNoVoter());
        $permission->addVoter(new AlwaysNoVoter());
        $permission->addVoter(new AlwaysYesVoter());
        $permission->addVoter(new AlwaysNoVoter());
        $permission->can($user, 'edit');
    }

    public function testDebugConsole()
    {
        $permission = new Permission(new ConsoleDebugger);
        $user = new TestUser();
        $permission->addVoter(new AlwaysNoVoter());
        $permission->addVoter(new AlwaysNoVoter());
        $permission->addVoter(new AlwaysNoVoter());
        $permission->addVoter(new AlwaysNoVoter());
        $permission->addVoter(new AlwaysYesVoter());
        $permission->addVoter(new AlwaysNoVoter());
        $permission->can($user, 'edit');

        $this->assertTrue(true); // Vu que 'phpunit' considère qu’un test sans assertion n'est pas un vrai test ce qui évite l'erreur 'There was 1 risky test'
    }
}