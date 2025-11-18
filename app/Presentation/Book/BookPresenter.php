<?php

namespace App\Presentation\Book;

use Nette\Application\UI\Presenter;
use Nette\Application\UI\Form;
use Nette\Http\FileUpload;

use App\Model\Book\BookRepository;
use App\Model\Author\AuthorRepository;
use Nette\Utils\Paginator;

class BookPresenter extends Presenter
{
    private const ITEMS_PER_PAGE = 2;
    public function __construct(
        private BookRepository $bookRepository,
        private AuthorRepository $authorRepository
    ) {}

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

    public function renderDefault(int $page = 1, string $author = ''): void
    {
        $books = $this->bookRepository->getBooksWithAuthors($author, self::ITEMS_PER_PAGE, ($page - 1) * self::ITEMS_PER_PAGE);
        $totalCount = $this->bookRepository->getBooksCountByAuthor($author);

        $paginator = new Paginator();
        $paginator->setItemCount($totalCount);
        $paginator->setItemsPerPage(self::ITEMS_PER_PAGE);
        $paginator->setPage($page);

        $this->template->books = $books;
        $this->template->paginator = $paginator;
        $this->template->searchAuthor = $author;
    }

    public function renderEdit(?int $id = null): void
    {
        $book = $id ? $this->bookRepository->getBookByIdWithAuthors($id) : null;
        $this->template->id = $id;

        if ($book) {
            $defaults = (array) $book;
            $defaults['authors'] = array_map(fn($a) => $a->id, $book->authors);
            $this['bookForm']->setDefaults($defaults);
        }
    }

    protected function createComponentBookForm(): Form
    {
        $form = new Form;

        $form->addText('title', 'Title')->setRequired();
        $form->addText('price', 'Price')->setRequired();

        $authors = $this->authorRepository->getAllAuthors();
        $form->addMultiSelect('authors', 'Authors', $authors)
            ->setRequired();

        $form->addUpload('image', 'Image')
            ->setRequired(false)
            ->addRule(Form::IMAGE, 'Image must be JPEG, PNG or GIF');

        $form->addSubmit('save', 'Save');
        $form->onSuccess[] = [$this, 'bookFormSucceeded'];
        return $form;
    }

    public function bookFormSucceeded(Form $form, \stdClass $values): void
    {
        $id = $this->getParameter('id');

        $file = $values->image;
        $imageUrl = null;

        if ($file instanceof FileUpload && $file->isOk()) {
            $imagePath = 'uploads/' . $file->getSanitizedName();
            $file->move($imagePath);
            $imageUrl = $imagePath;
        }

        $bookData = [
            'title' => $values->title,
            'price' => $values->price,
            'image_url' => $imageUrl,
        ];

        if ($id) {
            if (!$imageUrl) {
                unset($bookData['image_url']);
            }

            $this->bookRepository->updateBookWithAuthors($id, $bookData, $values->authors);
            $this->flashMessage('Book updated.', 'success');
        } else {
            $bookId = $this->bookRepository->insertBookWithAuthors($bookData, $values->authors);
            $this->flashMessage('Book added.', 'success');
        }

        $this->redirect('default');
    }

    public function handleDelete(int $id): void
    {
        $this->bookRepository->delete($id);
        $this->flashMessage('Book deleted.', 'success');
        $this->redirect('this');
    }
}
