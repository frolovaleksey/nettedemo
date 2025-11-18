<?php

declare(strict_types=1);

namespace App\Presentation\Sign;

use Nette;
use Nette\Application\UI\Form;
use Nette\Database\Explorer;
use Nette\Security\Passwords;

final class SignPresenter extends Nette\Application\UI\Presenter
{
    private Explorer $database;
    private Passwords $passwords;

    public function __construct(Explorer $database, Passwords $passwords)
    {
        parent::__construct();
        $this->database = $database;
        $this->passwords = $passwords;
    }


    public function createComponentSignInForm(): Form
    {
        $form = new Form;
        $form->addText('username', 'Username:')
            ->setRequired();
        $form->addPassword('password', 'Password:')
            ->setRequired();
        $form->addSubmit('send', 'Sign in');
        $form->onSuccess[] = [$this, 'signInFormSucceeded'];
        return $form;
    }

    public function signInFormSucceeded(Form $form, \stdClass $values): void
    {
        try {
            $this->getUser()->login($values->username, $values->password);
            $this->redirect('Home:default');
        } catch (Nette\Security\AuthenticationException $e) {
            $form->addError('Login failed: ' . $e->getMessage());
        }
    }

    public function actionOut(): void
    {
        $this->getUser()->logout();
        $this->redirect('Sign:in');
    }

    public function createComponentRegisterForm(): Nette\Application\UI\Form
    {
        $form = new Nette\Application\UI\Form;
        $form->addText('username', 'Username:')
            ->setRequired('Please enter a username.');

        $form->addPassword('password', 'Password:')
            ->setRequired('Please enter a password.')
            ->addRule($form::MIN_LENGTH, 'Password must be at least %d characters long.', 6);

        $form->addSubmit('send', 'Register');
        $form->onSuccess[] = [$this, 'registerFormSucceeded'];
        return $form;
    }

    public function registerFormSucceeded(Nette\Application\UI\Form $form, \stdClass $values): void
    {
        $existing = $this->database->table('users')
            ->where('username', $values->username)
            ->fetch();

        if ($existing) {
            $form->addError('This username is already taken.');
            return;
        }

        $this->database->table('users')->insert([
            'username' => $values->username,
            'password_hash' => $this->passwords->hash($values->password),
        ]);

        $this->flashMessage('Registration successful. You can now log in.', 'success');
        $this->redirect('Sign:in');
    }
}
