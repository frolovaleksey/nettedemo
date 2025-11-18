<?php

namespace App\Form\Author;

use Nette\Application\UI\Form;

final class AuthorFormFactory
{
    public function create(): Form
    {
        $form = new Form;

        $form->addHidden('id');

        $form->addText('first_name', 'First name:')
            ->setRequired();

        $form->addText('last_name', 'Last name:')
            ->setRequired();

        $form->addSubmit('save', 'Save');

        return $form;
    }
}
