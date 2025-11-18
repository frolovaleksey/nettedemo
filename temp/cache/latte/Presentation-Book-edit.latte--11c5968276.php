<?php

declare(strict_types=1);

use Latte\Runtime as LR;

/** source: D:\Server3\OSPanel\home\nettedemo\nettedemo\app\Presentation\Book/edit.latte */
final class Template_11c5968276 extends Latte\Runtime\Template
{
	public const Source = 'D:\\Server3\\OSPanel\\home\\nettedemo\\nettedemo\\app\\Presentation\\Book/edit.latte';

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


	/** {block content} on line 1 */
	public function blockContent(array $ʟ_args): void
	{
		extract($this->params);
		extract($ʟ_args);
		unset($ʟ_args);

		echo '
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow mt-6">
        <h1>';
		if ($id) /* line 4 */ {
			echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.edit_book', $ᴛ_contributteTranslationPrefix ?? null))) /* line 4 */;
		} else /* line 4 */ {
			echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.add_book', $ᴛ_contributteTranslationPrefix ?? null))) /* line 4 */;
		}
		echo '</h1>


';
		$form = $this->global->formsStack[] = $this->global->uiControl['bookForm'] /* line 7 */;
		Nette\Bridges\FormsLatte\Runtime::initializeForm($form);
		echo '           <form';
		echo Nette\Bridges\FormsLatte\Runtime::renderFormBegin(end($this->global->formsStack), ['enctype' => null], false) /* line 7 */;
		echo ' enctype="multipart/form-data">


                <div>
                    <label for="title">Title:</label>
                    <input';
		echo ($ʟ_elem = Nette\Bridges\FormsLatte\Runtime::item('title', $this->global)->getControlPart())->addAttributes(['id' => null, 'type' => null])->attributes() /* line 12 */;
		echo ' id="title" type="text" />
                </div>

                <div>
                    <label for="price">Price:</label>
                    <input';
		echo ($ʟ_elem = Nette\Bridges\FormsLatte\Runtime::item('price', $this->global)->getControlPart())->addAttributes(['id' => null, 'type' => null])->attributes() /* line 17 */;
		echo ' id="price" type="text" />
                </div>

                <div>
                    <label for="authors">Authors:</label>
                    <select';
		echo ($ʟ_elem = Nette\Bridges\FormsLatte\Runtime::item('authors', $this->global)->getControlPart())->addAttributes(['id' => null, 'multiple' => null, 'size' => null])->attributes() /* line 22 */;
		echo ' id="authors" multiple size="5">';
		echo $ʟ_elem->getHtml() /* line 22 */;
		echo '</select>
                </div>

                <div>
                    <label for="image">Image:</label>
                    <input';
		echo ($ʟ_elem = Nette\Bridges\FormsLatte\Runtime::item('image', $this->global)->getControlPart())->addAttributes(['id' => null, 'type' => null])->attributes() /* line 31 */;
		echo ' id="image" type="file" />
                </div>

                <div>
                    <input type="submit"';
		echo ($ʟ_elem = Nette\Bridges\FormsLatte\Runtime::item('save', $this->global)->getControlPart())->addAttributes(['type' => null, 'value' => null])->attributes() /* line 35 */;
		echo ' value="Save" />
                </div>

            ';
		echo Nette\Bridges\FormsLatte\Runtime::renderFormEnd(end($this->global->formsStack), false) /* line 7 */;
		echo '</form>
';
		array_pop($this->global->formsStack);
		echo '    </div>

';
	}
}
