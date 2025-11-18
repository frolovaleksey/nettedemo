<?php

use Symfony\Component\Translation\MessageCatalogue;

$catalogue = new MessageCatalogue('en', array (
  'locale' => 
  array (
    'congratulations' => 'Congratulations!',
    'authors' => 'Authors',
    'add_author' => 'Add Author',
    'edit_author' => 'Edit Author',
    'save' => 'Save',
    'first_name' => 'First Name',
    'last_name' => 'Last Name',
  ),
));

$catalogueEn_US = new MessageCatalogue('en_US', array (
));
$catalogue->addFallbackCatalogue($catalogueEn_US);

return $catalogue;
