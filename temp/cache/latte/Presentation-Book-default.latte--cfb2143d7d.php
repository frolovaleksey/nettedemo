<?php

declare(strict_types=1);

use Latte\Runtime as LR;

/** source: D:\Server3\OSPanel\home\nettedemo\nettedemo\app\Presentation\Book/default.latte */
final class Template_cfb2143d7d extends Latte\Runtime\Template
{
	public const Source = 'D:\\Server3\\OSPanel\\home\\nettedemo\\nettedemo\\app\\Presentation\\Book/default.latte';

	public const Blocks = [
		['content' => 'blockContent'],
	];


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		if ($this->global->snippetDriver?->renderSnippets($this->blocks[self::LayerSnippet], $this->params)) {
			return;
		}

		$this->renderBlock('content', get_defined_vars()) /* line 1 */;
	}


	public function prepare(): array
	{
		extract($this->params);

		if (!$this->getReferringTemplate() || $this->getReferenceType() === 'extends') {
			foreach (array_intersect_key(['book' => '36'], $this->params) as $ʟ_v => $ʟ_l) {
				trigger_error("Variable \$$ʟ_v overwritten in foreach on line $ʟ_l");
			}
		}
		return get_defined_vars();
	}


	/** {block content} on line 1 */
	public function blockContent(array $ʟ_args): void
	{
		extract($this->params);
		extract($ʟ_args);
		unset($ʟ_args);

		echo '
    <div class="max-w-3xl mx-auto p-6 bg-white shadow-lg rounded-lg mt-6">

        <h1>';
		echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.books', $ᴛ_contributteTranslationPrefix ?? null))) /* line 5 */;
		echo '</h1>

        <div class="mb-6 flex flex-col md:flex-row gap-4">
            <a href="';
		echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('edit')) /* line 8 */;
		echo '"
                    class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150"
            >';
		echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.add_book', $ᴛ_contributteTranslationPrefix ?? null))) /* line 10 */;
		echo '</a>
        </div>

';
		$this->createTemplate('../components/flashMessages.latte', $this->params, 'include')->renderToContentType('html') /* line 13 */;
		echo '
        <div class="mb-6">
            <form method="get" action="';
		echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('this')) /* line 16 */;
		echo '">
                <input type="text" name="author" value="';
		echo LR\Filters::escapeHtmlAttr($searchAuthor) /* line 17 */;
		echo '" placeholder="Search by author"
                       class="px-4 py-2 border rounded w-full md:w-1/2" />
                <button type="submit"
                        class="ml-2 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-500">
                    ';
		echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.search', $ᴛ_contributteTranslationPrefix ?? null))) /* line 21 */;
		echo '
                </button>
            </form>
        </div>

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>';
		echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.boot_title', $ᴛ_contributteTranslationPrefix ?? null))) /* line 30 */;
		echo '</th>
                <th>';
		echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.author', $ᴛ_contributteTranslationPrefix ?? null))) /* line 31 */;
		echo '</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
';
		foreach ($books as $book) /* line 36 */ {
			echo '                <tr>
                    <td>';
			echo LR\Filters::escapeHtmlText($book->id) /* line 38 */;
			echo '</td>
                    <td>';
			echo LR\Filters::escapeHtmlText($book->title) /* line 39 */;
			echo '</td>
                    <td><td>';
			echo LR\Filters::escapeHtmlText($book->authors) /* line 40 */;
			echo '</td></td>
                    <td>
                        <a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('edit', ['id' => $book->id])) /* line 42 */;
			echo '">Edit</a>
                    </td>
                    <td>
                        <a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('delete!', ['id' => $book->id])) /* line 45 */;
			echo '"
                                onclick="return confirm(\'Delete book?\');">Delete</a>
                    </td>
                </tr>
';

		}

		echo '            </tbody>
        </table>

        <div class="pagination">
';
		if ($paginator->getPage() > 1) /* line 54 */ {
			echo '                <a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiPresenter->link('this', ['page' => $paginator->getPage() - 1, 'author' => $searchAuthor])) /* line 55 */;
			echo '">← ';
			echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.prev', $ᴛ_contributteTranslationPrefix ?? null))) /* line 55 */;
			echo '</a>
';
		}
		echo '
            ';
		echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.page', $ᴛ_contributteTranslationPrefix ?? null))) /* line 58 */;
		echo ' ';
		echo LR\Filters::escapeHtmlText($paginator->getPage()) /* line 58 */;
		echo ' из ';
		echo LR\Filters::escapeHtmlText($paginator->getPageCount()) /* line 58 */;
		echo '

';
		if ($paginator->getPage() < $paginator->getPageCount()) /* line 60 */ {
			echo '                <a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiPresenter->link('this', ['page' => $paginator->getPage() + 1, 'author' => $searchAuthor])) /* line 61 */;
			echo '">';
			echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.next', $ᴛ_contributteTranslationPrefix ?? null))) /* line 61 */;
			echo ' →</a>
';
		}
		echo '        </div>
    </div>
';
	}
}
