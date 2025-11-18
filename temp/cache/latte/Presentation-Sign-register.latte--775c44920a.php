<?php

declare(strict_types=1);

use Latte\Runtime as LR;

/** source: D:\Server3\OSPanel\home\nettedemo\nettedemo\app\Presentation\Sign/register.latte */
final class Template_775c44920a extends Latte\Runtime\Template
{
	public const Source = 'D:\\Server3\\OSPanel\\home\\nettedemo\\nettedemo\\app\\Presentation\\Sign/register.latte';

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
			foreach (array_intersect_key(['error' => '21'], $this->params) as $ʟ_v => $ʟ_l) {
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

		echo '<div class="max-w-3xl mx-auto p-6 bg-white shadow-lg rounded-lg mt-6">
    <h1>Register</h1>

    ';
		$form = $this->global->formsStack[] = $this->global->uiControl['registerForm'] /* line 5 */;
		Nette\Bridges\FormsLatte\Runtime::initializeForm($form);
		echo Nette\Bridges\FormsLatte\Runtime::renderFormBegin($form, []) /* line 5 */;
		echo '
        <div>
            ';
		echo ($ʟ_label = Nette\Bridges\FormsLatte\Runtime::item('username', $this->global)->getLabel())?->addAttributes(['class' => 'block text-gray-700']) /* line 7 */;
		echo '
            ';
		echo Nette\Bridges\FormsLatte\Runtime::item('username', $this->global)->getControl()->addAttributes(['class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1']) /* line 8 */;
		echo '
        </div>
        <div>
            ';
		echo ($ʟ_label = Nette\Bridges\FormsLatte\Runtime::item('password', $this->global)->getLabel())?->addAttributes(['class' => 'block text-gray-700']) /* line 11 */;
		echo '
            ';
		echo Nette\Bridges\FormsLatte\Runtime::item('password', $this->global)->getControl()->addAttributes(['class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1']) /* line 12 */;
		echo '
        </div>
        <div>
            ';
		echo Nette\Bridges\FormsLatte\Runtime::item('send', $this->global)->getControl()->addAttributes(['class' => 'inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150']) /* line 15 */;
		echo '
        </div>

';
		$errors = $form->getErrors() /* line 18 */;
		if ($errors) /* line 19 */ {
			echo '            <ul class="errors">
';
			foreach ($errors as $error) /* line 21 */ {
				echo '                    <li>';
				echo LR\Filters::escapeHtmlText($error) /* line 22 */;
				echo '</li>
';

			}

			echo '            </ul>
';
		}
		echo '    ';
		echo Nette\Bridges\FormsLatte\Runtime::renderFormEnd(array_pop($this->global->formsStack)) /* line 26 */;

		echo '

    <p><a href="';
		echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('Sign:in')) /* line 28 */;
		echo '">Back to login</a></p>
</div>
';
	}
}
