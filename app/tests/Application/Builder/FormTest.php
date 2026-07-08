<?php

namespace Tests\Domain\Application\Builder;

use App\Domain\Application\Builder\Form;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class FormTest extends TestCase {

    private $form;

    /**
     * Méthode qui s'exécute avant chaque test pour initialiser un objet `Form` avec des données et des erreurs simulées
     * @return void
    */
    protected function setUp(): void
    {
        $data = ['username' => 'adama', 'email' => 'adam@gmail.com'];
        $errors = ['username' => 'Le champ ne peut pas être vide'];
        $this->form = new Form($data, $errors);

        /*
            $this->form = new \App\Domain\Application\Builder\Form(
                ['name' => 'John', 'email' => 'john@example.com'], // Données de test
                ['name' => 'Name is required', 'email' => 'Email is invalid'] // Erreurs de test
            );
        */
    }

    public function testInput()
    {
        $html = $this->form->input('text', 'username', 'Username');
        $this->assertStringContainsString('<input type="text"', $html);
        $this->assertStringContainsString('value="adama"', $html);
        $this->assertStringContainsString('class="form-control invalid"', $html);
    }

    public function testFile()
    {
        $html = $this->form->file('file_upload', 'Upload File');
        $this->assertStringContainsString('<input type="file"', $html);
        $this->assertStringContainsString('name="file_upload"', $html);
    }

    public function testTextarea()
    {
        $html = $this->form->textarea('description', 'Description');
        $this->assertStringContainsString('<textarea', $html);
        $this->assertStringContainsString('name="description"', $html);
    }

    public function testSelect()
    {
        $options = ['1' => 'Option 1', '2' => 'Option 2'];
        $html = $this->form->select('options', 'Select an Option', $options);
        $this->assertStringContainsString('<select', $html);
        $this->assertStringContainsString('<option value="1">Option 1</option>', $html);
        $this->assertStringContainsString('<option value="2">Option 2</option>', $html);
    }

    public function testCheckbox()
    {
        $html = $this->form->checkbox('agree', 'I agree');
        $this->assertStringContainsString('<input type="checkbox"', $html);
        $this->assertStringContainsString('name="agree[]"', $html);
    }

    public function testRadio()
    {
        $html = $this->form->radio('gender', 'Male');
        $this->assertStringContainsString('<input type="radio"', $html);
        $this->assertStringContainsString('value="Male"', $html);
        $this->assertStringContainsString('checked', $html);  // Si la valeur correspond à celle de $data['gender']
    }


    /**
     * Vérifie que la méthode `input()` génère correctement un champ de texte avec les bonnes valeurs et classes.
     * @return void
     */
    public function testInputField()
    {
        $result = $this->form->input('text', 'name', 'Full Name');
        $this->assertStringContainsString('<input type="text"', $result);
        $this->assertStringContainsString('name="name"', $result);
        $this->assertStringContainsString('value="John"', $result);
        $this->assertStringContainsString('class="form-control invalid"', $result);
        $this->assertStringContainsString('Full Name', $result);
        $this->assertStringContainsString('Name is required', $result);
    }

    public function testFileField()
    {
        $result = $this->form->file('avatar', 'Avatar');
        $this->assertStringContainsString('<input type="file"', $result);
        $this->assertStringContainsString('name="avatar"', $result);
        $this->assertStringContainsString('Avatar', $result);
    }

    public function testTextareaField()
    {
        $result = $this->form->textarea('bio', 'Biography');
        $this->assertStringContainsString('<textarea', $result);
        $this->assertStringContainsString('name="bio"', $result);
        $this->assertStringContainsString('Biography', $result);
        $this->assertStringContainsString('John', $result); // Should contain the value
    }

    public function testSelectField()
    {
        $result = $this->form->select('country', 'Country', ['us' => 'United States', 'fr' => 'France']);
        $this->assertStringContainsString('<select', $result);
        $this->assertStringContainsString('name="country"', $result);
        $this->assertStringContainsString('<option value="us" selected>United States</option>', $result); // Assuming the data contains 'us'
        $this->assertStringContainsString('<option value="fr">France</option>', $result);
    }

    public function testCheckboxField()
    {
        $result = $this->form->checkbox('interests', 'Sports');
        $this->assertStringContainsString('<input type="checkbox"', $result);
        $this->assertStringContainsString('name="interests[]"', $result);
        $this->assertStringContainsString('Sports', $result);
    }

    public function testRadioField()
    {
        $result = $this->form->radio('gender', 'Male');
        $this->assertStringContainsString('<input type="radio"', $result);
        $this->assertStringContainsString('name="gender"', $result);
        $this->assertStringContainsString('Male', $result);
    }

    public function testHiddenField()
    {
        $result = $this->form->hidden('token', 'abc123');
        $this->assertStringContainsString('<input type="hidden"', $result);
        $this->assertStringContainsString('name="token"', $result);
        $this->assertStringContainsString('value="abc123"', $result);
    }

    public function testRenderAttributes()
    {
        $reflection = new ReflectionClass($this->form);
        $method = $reflection->getMethod('renderAttributes');
        $method->setAccessible(true);

        $attributes = ['class' => 'test', 'id' => 'field1'];
        $result = $method->invoke($this->form, $attributes);

        $this->assertEquals(' class="test" id="field1"', $result);
    }

    public function testGetValueWithArray()
    {
        $reflection = new ReflectionClass($this->form);
        $method = $reflection->getMethod('getValue');
        $method->setAccessible(true);

        $result = $method->invoke($this->form, 'name');
        $this->assertEquals('John', $result);
    }

    public function testGetValueWithObject()
    {
        // Simuler un objet avec un getter
        $object = new class {
            public function getEmail()
            {
                return 'test@example.com';
            }
        };

        $this->form = new Form($object, []);
        $reflection = new ReflectionClass($this->form);
        $method = $reflection->getMethod('getValue');
        $method->setAccessible(true);

        $result = $method->invoke($this->form, 'email');
        $this->assertEquals('test@example.com', $result);
    }

}