<?php
declare(strict_types = 1);

namespace App\Model\Book;

use App\Model\ModelRepository;


class BookRepository extends ModelRepository
{
    protected $table = 'books';

    public function getBooksWithAuthors(string $authorName = '', int $limit = 10, int $offset = 0): array
    {
        return $this->db->query(
            '
            SELECT 
                b.id, b.title, b.price, b.image_url,
                GROUP_CONCAT(a.first_name ORDER BY a.first_name SEPARATOR ", ") AS authors
            FROM books b
            LEFT JOIN book_author ba ON ba.book_id = b.id
            LEFT JOIN authors a ON a.id = ba.author_id
            WHERE a.first_name LIKE ?
            GROUP BY b.id
            ORDER BY b.title ASC
            LIMIT ? OFFSET ?
            ',
            "%$authorName%",
            $limit,
            $offset
        )->fetchAll();
    }

    public function getBooksCountByAuthor(string $authorName = ''): int
    {
        return (int)$this->db->query(
            '
            SELECT COUNT(DISTINCT b.id) AS cnt
            FROM books b
            LEFT JOIN book_author ba ON ba.book_id = b.id
            LEFT JOIN authors a ON a.id = ba.author_id
            WHERE a.first_name LIKE ?
            ',
            "%$authorName%"
        )->fetchField();
    }

    public function insertBookWithAuthors(array $data, array $authorIds): int
    {
        $book = $this->db->table($this->getTable())->insert($data);
        foreach ($authorIds as $authorId) {
            $this->db->table('book_author')->insert([
                'book_id' => $book->id,
                'author_id' => $authorId
            ]);
        }
        return $book->id;
    }

    public function getBookByIdWithAuthors(int $id): ?\stdClass
    {
        $book = $this->db->table($this->getTable())->get($id);
        if (!$book) {
            return null;
        }

        $authors = $this->db->table('authors')
            ->select('authors.*')
            ->where(':book_author.book_id', $id)
            ->fetchAll();

        $result = (object) $book->toArray();
        $result->authors = $authors;

        return $result;
    }

    public function updateBookWithAuthors(int $id, array $data, array $authorIds): void
    {
        // Обновляем данные книги
        $this->db->table($this->getTable())
            ->where('id', $id)
            ->update($data);

        // Удаляем старые связи с авторами
        $this->db->table('book_author')
            ->where('book_id', $id)
            ->delete();

        // Добавляем новые связи
        foreach ($authorIds as $authorId) {
            $this->db->table('book_author')->insert([
                'book_id' => $id,
                'author_id' => $authorId,
            ]);
        }
    }
}