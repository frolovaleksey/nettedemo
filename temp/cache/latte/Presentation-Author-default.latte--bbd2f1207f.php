<?php

declare(strict_types=1);

use Latte\Runtime as LR;

/** source: D:\Server3\OSPanel\home\nettedemo\nettedemo\app\Presentation\Author/default.latte */
final class Template_bbd2f1207f extends Latte\Runtime\Template
{
	public const Source = 'D:\\Server3\\OSPanel\\home\\nettedemo\\nettedemo\\app\\Presentation\\Author/default.latte';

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
			foreach (array_intersect_key(['flash' => '13', 'author' => '29'], $this->params) as $ʟ_v => $ʟ_l) {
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
		echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.authors', $ᴛ_contributteTranslationPrefix ?? null))) /* line 5 */;
		echo '</h1>

        <div class="mb-6 flex flex-col md:flex-row gap-4">
            <a href="';
		echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('edit')) /* line 8 */;
		echo '"
               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150"
            >';
		echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.add_author', $ᴛ_contributteTranslationPrefix ?? null))) /* line 10 */;
		echo '</a>
        </div>

';
		foreach ($flashes as $flash) /* line 13 */ {
			echo '                <div class="flash ';
			echo LR\Filters::escapeHtmlAttr($flash->type) /* line 14 */;
			echo '">
                    ';
			echo LR\Filters::escapeHtmlText($flash->message) /* line 15 */;
			echo '
                </div>
';

		}

		echo '
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>';
		echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.first_name', $ᴛ_contributteTranslationPrefix ?? null))) /* line 23 */;
		echo '</th>
                    <th>';
		echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.last_name', $ᴛ_contributteTranslationPrefix ?? null))) /* line 24 */;
		echo '</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
';
		foreach ($authors as $author) /* line 29 */ {
			echo '                    <tr>
                        <td>';
			echo LR\Filters::escapeHtmlText($author->id) /* line 31 */;
			echo '</td>
                        <td>';
			echo LR\Filters::escapeHtmlText($author->first_name) /* line 32 */;
			echo '</td>
                        <td>';
			echo LR\Filters::escapeHtmlText($author->last_name) /* line 33 */;
			echo '</td>
                        <td>
                            <a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('edit', ['id' => $author->id])) /* line 35 */;
			echo '">Edit</a>
                        </td>
                        <td>
                            <a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('delete!', ['id' => $author->id])) /* line 38 */;
			echo '"
                                    onclick="return confirm(\'Delete author?\');">Delete</a>
                        </td>
                    </tr>
';

		}

		echo '                </tbody>
            </table>

            <div class="pagination">
';
		if ($paginator->getPage() > 1) /* line 47 */ {
			echo '                    <a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiPresenter->link('this', ['page' => $paginator->getPage() - 1])) /* line 48 */;
			echo '">← ';
			echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.prev', $ᴛ_contributteTranslationPrefix ?? null))) /* line 48 */;
			echo '</a>
';
		}
		echo '
                    ';
		echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.page', $ᴛ_contributteTranslationPrefix ?? null))) /* line 51 */;
		echo ' ';
		echo LR\Filters::escapeHtmlText($paginator->getPage()) /* line 51 */;
		echo ' из ';
		echo LR\Filters::escapeHtmlText($paginator->getPageCount()) /* line 51 */;
		echo '

';
		if ($paginator->getPage() < $paginator->getPageCount()) /* line 53 */ {
			echo '                    <a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiPresenter->link('this', ['page' => $paginator->getPage() + 1])) /* line 54 */;
			echo '">';
			echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.next', $ᴛ_contributteTranslationPrefix ?? null))) /* line 54 */;
			echo ' →</a>
';
		}
		echo '            </div>
    </div>
';
	}
}
