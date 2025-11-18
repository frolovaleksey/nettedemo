<?php

declare(strict_types=1);

namespace App\Presentation\Author;

use App\Form\Author\AuthorFormFactory;
use App\Model\Author\AuthorRepository;
use Nette\Application\UI\Presenter;
use Nette\Utils\Paginator;
use Nette\Application\UI\Form;
use Contributte\Translation\Translator;

final class AuthorPresenter extends Presenter
{
    private const ITEMS_PER_PAGE = 2;

    public function __construct(
        private AuthorRepository $authorRepository,
        private AuthorFormFactory $authorFormFactory,

    ) {
    }

    public function startup(): void
    {
        parent::startup();

        $publicActions = ['default'];

        if (!in_array($this->getAction(), $publicActions, true)) {
            if (!$this->getUser()->isLoggedIn()) {
                $this->flashMessage('Please sign in to continue.', 'warning');
                $this->redirect('Sign:in');
            }
        }
    }

    public function renderDefault(int $page = 1): void
    {
        $paginator = new Paginator;
        $paginator->setItemsPerPage(self::ITEMS_PER_PAGE);
        $paginator->setPage($page);

        $totalItems = $this->authorRepository->countAll();
        $paginator->setItemCount($totalItems);

        $this->template->authors = $this->authorRepository->getAllPaginated(
            $paginator->getLength(),
            $paginator->getOffset()
        );
        $this->template->paginator = $paginator;
    }

    public function renderEdit(?int $id = null): void
    {
        $this->template->id = null;
        if ($id !== null) {
            $author = $this->authorRepository->getById($id);
            if (!$author) {
                $this->error('Author not found');
            }
            $this['authorForm']->setDefaults($author);

            $this->template->id = $id;
        }
    }

    protected function createComponentAuthorForm(): Form
    {
        $form = $this->authorFormFactory->create();

        $form->onSuccess[] = function (Form $form, array $values): void {
            if ($values['id']) {
                $this->authorRepository->update((int) $values['id'], $values);
                $this->flashMessage('Author updated.');
            } else {
                $this->authorRepository->insert($values);
                $this->flashMessage('Author added.');
            }

            $this->redirect('default');
        };

        return $form;
    }

    public function handleDelete(int $id): void
    {
        $author = $this->authorRepository->getById($id);
        if (!$author) {
            $this->error('Author not found');
        }

        $this->authorRepository->delete($id);
        $this->flashMessage("Author has been deleted.", 'success');
        $this->redirect('this');
    }
}