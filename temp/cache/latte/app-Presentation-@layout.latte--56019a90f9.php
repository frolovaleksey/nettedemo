<?php

declare(strict_types=1);

use Latte\Runtime as LR;

/** source: D:\Server3\OSPanel\home\nettedemo\nettedemo\app\Presentation/@layout.latte */
final class Template_56019a90f9 extends Latte\Runtime\Template
{
	public const Source = 'D:\\Server3\\OSPanel\\home\\nettedemo\\nettedemo\\app\\Presentation/@layout.latte';

	public const Blocks = [
		['scripts' => 'blockScripts'],
	];


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		if ($this->global->snippetDriver?->renderSnippets($this->blocks[self::LayerSnippet], $this->params)) {
			return;
		}

		echo '<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>';
		if ($this->hasBlock('title')) /* line 5 */ {
			$this->renderBlock('title', [], function ($s, $type) {
				$ʟ_fi = new LR\FilterInfo($type);
				return LR\Filters::convertTo($ʟ_fi, 'html', $this->filters->filterContent('stripHtml', $ʟ_fi, $s));
			}) /* line 5 */;
			echo ' | ';
		}
		echo 'Nette Demo</title>
	<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 128 128%22><text y=%221.2em%22 font-size=%2296%22>⚫️</text><text y=%221.3em%22 x=%220.2em%22 font-size=%2276%22 fill=%22%23fff%22>sf</text></svg>">
	<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="font-sans antialiased">
<div>


	<div class="min-h-screen bg-gray-100">
		<nav class="bg-white border-b border-gray-100">
			<!-- Primary Navigation Menu -->
			<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
				<div class="flex justify-between h-16">
					<div class="flex">
						<!-- Navigation Links -->
						<div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
							<a href="';
		echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('Home:default')) /* line 21 */;
		echo '">Main</a>
							<a href="';
		echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('Book:default')) /* line 22 */;
		echo '">Books</a>
							<a href="';
		echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('Author:default')) /* line 23 */;
		echo '">Authors</a>
						</div>
					</div>

					<div class="hidden sm:flex sm:items-center sm:ms-6">

						<div>
';
		if ($user->isLoggedIn()) /* line 30 */ {
			echo '                                    <a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('Sign:out')) /* line 31 */;
			echo '" class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
									Log Out
							</a>
';
		} else /* line 34 */ {
			echo '                                    <a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('Sign:in')) /* line 35 */;
			echo '" class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
									Log in
							</a>

                                    <a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('Sign:register')) /* line 39 */;
			echo '" class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
									Register
							</a>
';
		}
		echo '						</div>
					</div>
				</div>
			</div>

			<!-- Responsive Navigation Menu -->
			<div class="hidden showingNavigationDropdown">
				<div class="pt-2 pb-3 space-y-1">
					<a href="" >
						Dashboard
					</a>
				</div>

				<!-- Responsive Settings Options -->
				<div class="pt-4 pb-1 border-t border-gray-200" >
					<div class="flex items-center px-4">
						<div  class="shrink-0 me-3">
							<img class="size-10 rounded-full object-cover" >
						</div>

						<div>
							<div class="font-medium text-base text-gray-800">

							</div>
							<div class="font-medium text-sm text-gray-500">

							</div>
						</div>
					</div>

					<div class="mt-3 space-y-1">
						<!-- Authentication -->
						<form method="POST" >
							<a href="" >
								Log Out
							</a>
						</form>


					</div>
				</div>
			</div>
		</nav>

		<!-- Page Heading -->
		<header class="bg-white shadow">
			<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
				Nette demo application
			</div>
		</header>

		<!-- Page Content -->
		<main>

';
		$this->renderBlock('content', [], 'html') /* line 97 */;
		echo '
		</main>
	</div>
</div>

';
		$this->renderBlock('scripts', get_defined_vars()) /* line 103 */;
		echo '</body>
</html>
';
	}


	/** {block scripts} on line 103 */
	public function blockScripts(array $ʟ_args): void
	{
		echo '		<script src="https://unpkg.com/nette-forms@3"></script>
';
	}
}
