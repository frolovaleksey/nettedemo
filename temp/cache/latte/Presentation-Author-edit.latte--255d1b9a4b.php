<?php

declare(strict_types=1);

use Latte\Runtime as LR;

/** source: D:\Server3\OSPanel\home\nettedemo\nettedemo\app\Presentation\Author/edit.latte */
final class Template_255d1b9a4b extends Latte\Runtime\Template
{
	public const Source = 'D:\\Server3\\OSPanel\\home\\nettedemo\\nettedemo\\app\\Presentation\\Author/edit.latte';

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
			foreach (array_intersect_key(['error' => '13'], $this->params) as $ʟ_v => $ʟ_l) {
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
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow mt-6">
        <h1>';
		if ($id) /* line 4 */ {
			echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.edit_author', $ᴛ_contributteTranslationPrefix ?? null))) /* line 4 */;
		} else /* line 4 */ {
			echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.add_author', $ᴛ_contributteTranslationPrefix ?? null))) /* line 4 */;
		}
		echo '</h1>


        ';
		$form = $this->global->formsStack[] = $this->global->uiControl['authorForm'] /* line 7 */;
		Nette\Bridges\FormsLatte\Runtime::initializeForm($form);
		echo Nette\Bridges\FormsLatte\Runtime::renderFormBegin($form, []) /* line 7 */;
		echo '
            <div class="mb-4">
                ';
		echo ($ʟ_label = Nette\Bridges\FormsLatte\Runtime::item('first_name', $this->global)->getLabel())?->addAttributes(['class' => 'block text-gray-700']) /* line 9 */;
		echo '
                ';
		echo Nette\Bridges\FormsLatte\Runtime::item('first_name', $this->global)->getControl()->addAttributes(['class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1']) /* line 10 */;
		echo "\n";
		if ($form['first_name']->getErrors()) /* line 11 */ {
			echo '                        <div class="text-danger">
';
			foreach ($form['first_name']->getErrors() as $error) /* line 13 */ {
				echo '                                <div>';
				echo LR\Filters::escapeHtmlText($error) /* line 14 */;
				echo '</div>
';

			}

			echo '                        </div>
';
		}
		echo '            </div>

            <div class="mb-4">
                ';
		echo ($ʟ_label = Nette\Bridges\FormsLatte\Runtime::item('last_name', $this->global)->getLabel())?->addAttributes(['class' => 'block text-gray-700']) /* line 21 */;
		echo '
                ';
		echo Nette\Bridges\FormsLatte\Runtime::item('last_name', $this->global)->getControl()->addAttributes(['class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1']) /* line 22 */;
		echo '
            </div>

            <button';
		$ʟ_tmp = ['class' => 'btn btn-primary'];
		echo Latte\Essential\Nodes\NAttrNode::attrs(isset($ʟ_tmp[0]) && is_array($ʟ_tmp[0]) ? $ʟ_tmp[0] : $ʟ_tmp, false) /* line 25 */;
		echo '>';
		echo LR\Filters::escapeHtmlText(($this->filters->translate)(\Contributte\Translation\Helpers::prefixMessage('locale.save', $ᴛ_contributteTranslationPrefix ?? null))) /* line 25 */;
		echo '</button>
        ';
		echo Nette\Bridges\FormsLatte\Runtime::renderFormEnd(array_pop($this->global->formsStack)) /* line 26 */;

		echo '
    </div>

';
	}
}
