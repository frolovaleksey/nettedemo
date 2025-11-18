<?php
// source: D:\Server3\OSPanel\home\nettedemo\nettedemo/config/common.neon
// source: D:\Server3\OSPanel\home\nettedemo\nettedemo/config/services.neon
// source: D:\Server3\OSPanel\home\nettedemo\nettedemo/config/local.neon
// source: D:\Server3\OSPanel\home\nettedemo\nettedemo/config/latte_blocks.neon
// source: array

/** @noinspection PhpParamsInspection,PhpMethodMayBeStaticInspection */

declare(strict_types=1);

class Container_2e12965f95 extends Nette\DI\Container
{
	protected array $aliases = [
		'application' => 'application.application',
		'cacheStorage' => 'cache.storage',
		'database.default' => 'database.default.connection',
		'database.default.context' => 'database.default.explorer',
		'httpRequest' => 'http.request',
		'httpResponse' => 'http.response',
		'nette.cacheJournal' => 'cache.journal',
		'nette.database.default' => 'database.default',
		'nette.database.default.context' => 'database.default.explorer',
		'nette.httpRequestFactory' => 'http.requestFactory',
		'nette.latteFactory' => 'latte.latteFactory',
		'nette.mailer' => 'mail.mailer',
		'nette.presenterFactory' => 'application.presenterFactory',
		'nette.templateFactory' => 'latte.templateFactory',
		'nette.userStorage' => 'security.userStorage',
		'session' => 'session.session',
		'user' => 'security.user',
	];

	protected array $wiring = [
		'Nette\DI\Container' => [['container']],
		'Nette\Application\Application' => [['application.application']],
		'Nette\Application\IPresenterFactory' => [['application.presenterFactory']],
		'Nette\Application\LinkGenerator' => [['application.linkGenerator']],
		'Nette\Caching\Storages\Journal' => [['cache.journal']],
		'Nette\Caching\Storage' => [['cache.storage']],
		'Nette\Database\Connection' => [['database.default.connection']],
		'Nette\Database\IStructure' => [['database.default.structure']],
		'Nette\Database\Structure' => [['database.default.structure']],
		'Nette\Database\Conventions' => [['database.default.conventions']],
		'Nette\Database\Conventions\DiscoveredConventions' => [['database.default.conventions']],
		'Nette\Database\Explorer' => [['database.default.explorer']],
		'Nette\Http\RequestFactory' => [['http.requestFactory']],
		'Nette\Http\IRequest' => [['http.request']],
		'Nette\Http\Request' => [['http.request']],
		'Nette\Http\IResponse' => [['http.response']],
		'Nette\Http\Response' => [['http.response']],
		'Nette\Bridges\ApplicationLatte\LatteFactory' => [['latte.latteFactory']],
		'Nette\Application\UI\TemplateFactory' => [['latte.templateFactory']],
		'Nette\Bridges\ApplicationLatte\TemplateFactory' => [['latte.templateFactory']],
		'Nette\Mail\Mailer' => [['mail.mailer']],
		'Nette\Security\Passwords' => [['security.passwords']],
		'Nette\Security\UserStorage' => [['security.userStorage']],
		'Nette\Security\User' => [['security.user']],
		'Nette\Http\Session' => [['session.session']],
		'Tracy\ILogger' => [['tracy.logger']],
		'Tracy\BlueScreen' => [['tracy.blueScreen']],
		'Tracy\Bar' => [['tracy.bar']],
		'Contributte\Translation\LocaleResolver' => [['translation.localeResolver']],
		'Contributte\Translation\LocalesResolvers\ResolverInterface' => [['translation.localeResolverRouter']],
		'Contributte\Translation\LocalesResolvers\Router' => [['translation.localeResolverRouter']],
		'Contributte\Translation\FallbackResolver' => [['translation.fallbackResolver']],
		'Symfony\Component\Config\ConfigCacheFactoryInterface' => [['translation.configCacheFactory']],
		'Symfony\Component\Config\ConfigCacheFactory' => [['translation.configCacheFactory']],
		'Symfony\Component\Translation\Translator' => [['translation.translator']],
		'Symfony\Contracts\Translation\TranslatorInterface' => [['translation.translator']],
		'Symfony\Component\Translation\TranslatorBagInterface' => [1 => ['translation.translator']],
		'Symfony\Contracts\Translation\LocaleAwareInterface' => [1 => ['translation.translator']],
		'Nette\Localization\Translator' => [['translation.translator']],
		'Contributte\Translation\Translator' => [['translation.translator']],
		'Symfony\Component\Translation\Loader\ArrayLoader' => [['translation.loaderNeon']],
		'Symfony\Component\Translation\Loader\LoaderInterface' => [['translation.loaderNeon']],
		'Contributte\Translation\Loaders\Neon' => [['translation.loaderNeon']],
		'Tracy\IBarPanel' => [['translation.tracyPanel']],
		'Contributte\Translation\Tracy\Panel' => [['translation.tracyPanel']],
		'Nette\Routing\RouteList' => [['01']],
		'Nette\Routing\Router' => [['01']],
		'ArrayAccess' => [2 => ['01', 'application.1', 'application.2', 'application.3', 'application.5', 'application.6']],
		'Nette\Application\Routers\RouteList' => [['01']],
		'App\Model\ModelRepository' => [['02', '05']],
		'App\Model\Author\AuthorRepository' => [['02']],
		'App\Form\Author\AuthorFormFactory' => [['03']],
		'Nette\Security\Authenticator' => [['04']],
		'Nette\Security\IAuthenticator' => [['04']],
		'App\Model\UserManager' => [['04']],
		'Nette\Application\UI\Presenter' => [
			2 => ['application.1', 'application.2', 'application.3', 'application.5', 'application.6'],
		],
		'Nette\Application\UI\Control' => [
			2 => ['application.1', 'application.2', 'application.3', 'application.5', 'application.6'],
		],
		'Nette\Application\UI\Component' => [
			2 => ['application.1', 'application.2', 'application.3', 'application.5', 'application.6'],
		],
		'Nette\ComponentModel\Container' => [
			2 => ['application.1', 'application.2', 'application.3', 'application.5', 'application.6'],
		],
		'Nette\ComponentModel\Component' => [
			2 => ['application.1', 'application.2', 'application.3', 'application.5', 'application.6'],
		],
		'Nette\Application\IPresenter' => [
			2 => [
				'application.1',
				'application.2',
				'application.3',
				'application.4',
				'application.5',
				'application.6',
				'application.7',
				'application.8',
			],
		],
		'Nette\Application\UI\Renderable' => [
			2 => ['application.1', 'application.2', 'application.3', 'application.5', 'application.6'],
		],
		'Nette\Application\UI\StatePersistent' => [
			2 => ['application.1', 'application.2', 'application.3', 'application.5', 'application.6'],
		],
		'Nette\Application\UI\SignalReceiver' => [
			2 => ['application.1', 'application.2', 'application.3', 'application.5', 'application.6'],
		],
		'Nette\ComponentModel\IContainer' => [
			2 => ['application.1', 'application.2', 'application.3', 'application.5', 'application.6'],
		],
		'Nette\ComponentModel\IComponent' => [
			2 => ['application.1', 'application.2', 'application.3', 'application.5', 'application.6'],
		],
		'App\Presentation\Author\AuthorPresenter' => [2 => ['application.1']],
		'App\Presentation\Book\BookPresenter' => [2 => ['application.2']],
		'App\Presentation\Error\Error4xx\Error4xxPresenter' => [2 => ['application.3']],
		'App\Presentation\Error\Error5xx\Error5xxPresenter' => [2 => ['application.4']],
		'App\Presentation\Home\HomePresenter' => [2 => ['application.5']],
		'App\Presentation\Sign\SignPresenter' => [2 => ['application.6']],
		'NetteModule\ErrorPresenter' => [2 => ['application.7']],
		'NetteModule\MicroPresenter' => [2 => ['application.8']],
		'App\Model\Book\BookRepository' => [['05']],
		'Contributte\Translation\Latte\Filters' => [['translation.latte.filters']],
		'Latte\Extension' => [['translation.latte.extension']],
		'Contributte\Translation\Latte\TranslatorExtension' => [['translation.latte.extension']],
	];


	public function __construct(array $params = [])
	{
		parent::__construct($params);
	}


	public function createService01(): Nette\Application\Routers\RouteList
	{
		return App\Core\RouterFactory::createRouter();
	}


	public function createService02(): App\Model\Author\AuthorRepository
	{
		return new App\Model\Author\AuthorRepository($this->getService('database.default.explorer'));
	}


	public function createService03(): App\Form\Author\AuthorFormFactory
	{
		return new App\Form\Author\AuthorFormFactory;
	}


	public function createService04(): App\Model\UserManager
	{
		return new App\Model\UserManager($this->getService('database.default.explorer'));
	}


	public function createService05(): App\Model\Book\BookRepository
	{
		return new App\Model\Book\BookRepository($this->getService('database.default.explorer'));
	}


	public function createServiceApplication__1(): App\Presentation\Author\AuthorPresenter
	{
		$service = new App\Presentation\Author\AuthorPresenter($this->getService('02'), $this->getService('03'));
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__2(): App\Presentation\Book\BookPresenter
	{
		$service = new App\Presentation\Book\BookPresenter($this->getService('05'), $this->getService('02'));
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__3(): App\Presentation\Error\Error4xx\Error4xxPresenter
	{
		$service = new App\Presentation\Error\Error4xx\Error4xxPresenter;
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__4(): App\Presentation\Error\Error5xx\Error5xxPresenter
	{
		return new App\Presentation\Error\Error5xx\Error5xxPresenter($this->getService('tracy.logger'));
	}


	public function createServiceApplication__5(): App\Presentation\Home\HomePresenter
	{
		$service = new App\Presentation\Home\HomePresenter;
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__6(): App\Presentation\Sign\SignPresenter
	{
		$service = new App\Presentation\Sign\SignPresenter(
			$this->getService('database.default.explorer'),
			$this->getService('security.passwords'),
		);
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__7(): NetteModule\ErrorPresenter
	{
		return new NetteModule\ErrorPresenter($this->getService('tracy.logger'));
	}


	public function createServiceApplication__8(): NetteModule\MicroPresenter
	{
		return new NetteModule\MicroPresenter($this, $this->getService('http.request'), $this->getService('01'));
	}


	public function createServiceApplication__application(): Nette\Application\Application
	{
		$service = new Nette\Application\Application(
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('http.request'),
			$this->getService('http.response'),
		);
		Nette\Bridges\ApplicationDI\ApplicationExtension::initializeBlueScreenPanel(
			$this->getService('tracy.blueScreen'),
			$service,
		);
		$this->getService('tracy.bar')->addPanel(new Nette\Bridges\ApplicationTracy\RoutingPanel(
			$this->getService('01'),
			$this->getService('http.request'),
			$this->getService('application.presenterFactory'),
		));
		return $service;
	}


	public function createServiceApplication__linkGenerator(): Nette\Application\LinkGenerator
	{
		return new Nette\Application\LinkGenerator(
			$this->getService('01'),
			$this->getService('http.request')->getUrl()->withoutUserInfo(),
			$this->getService('application.presenterFactory'),
		);
	}


	public function createServiceApplication__presenterFactory(): Nette\Application\IPresenterFactory
	{
		$service = new Nette\Application\PresenterFactory(new Nette\Bridges\ApplicationDI\PresenterFactoryCallback(
			$this,
			5,
			'D:\Server3\OSPanel\home\nettedemo\nettedemo/temp/cache/nette.application/touch',
		));
		$service->setMapping(['*' => 'App\Presentation\*\**Presenter']);
		return $service;
	}


	public function createServiceCache__journal(): Nette\Caching\Storages\Journal
	{
		return new Nette\Caching\Storages\SQLiteJournal('D:\Server3\OSPanel\home\nettedemo\nettedemo/temp/cache/journal.s3db');
	}


	public function createServiceCache__storage(): Nette\Caching\Storage
	{
		return new Nette\Caching\Storages\FileStorage(
			'D:\Server3\OSPanel\home\nettedemo\nettedemo/temp/cache',
			$this->getService('cache.journal'),
		);
	}


	public function createServiceContainer(): Nette\DI\Container
	{
		return $this;
	}


	public function createServiceDatabase__default__connection(): Nette\Database\Connection
	{
		$service = new Nette\Database\Connection(
			'mysql:host=MySQL-5.7;dbname=nettedemo',
			/*sensitive{*/'admin'/*}*/,
			/*sensitive{*/'admin'/*}*/,
			[],
		);
		Nette\Bridges\DatabaseTracy\ConnectionPanel::initialize(
			$service,
			true,
			'default',
			true,
			$this->getService('tracy.bar'),
			$this->getService('tracy.blueScreen'),
		);
		return $service;
	}


	public function createServiceDatabase__default__conventions(): Nette\Database\Conventions\DiscoveredConventions
	{
		return new Nette\Database\Conventions\DiscoveredConventions($this->getService('database.default.structure'));
	}


	public function createServiceDatabase__default__explorer(): Nette\Database\Explorer
	{
		return new Nette\Database\Explorer(
			$this->getService('database.default.connection'),
			$this->getService('database.default.structure'),
			$this->getService('database.default.conventions'),
			$this->getService('cache.storage'),
		);
	}


	public function createServiceDatabase__default__structure(): Nette\Database\Structure
	{
		return new Nette\Database\Structure($this->getService('database.default.connection'), $this->getService('cache.storage'));
	}


	public function createServiceHttp__request(): Nette\Http\Request
	{
		return $this->getService('http.requestFactory')->fromGlobals();
	}


	public function createServiceHttp__requestFactory(): Nette\Http\RequestFactory
	{
		$service = new Nette\Http\RequestFactory;
		$service->setProxy([]);
		return $service;
	}


	public function createServiceHttp__response(): Nette\Http\Response
	{
		$service = new Nette\Http\Response;
		$service->cookieSecure = $this->getService('http.request')->isSecured();
		return $service;
	}


	public function createServiceLatte__latteFactory(): Nette\Bridges\ApplicationLatte\LatteFactory
	{
		return new class ($this) implements Nette\Bridges\ApplicationLatte\LatteFactory {
			public function __construct(
				private Container_2e12965f95 $container,
			) {
			}


			public function create(): Latte\Engine
			{
				$service = new Latte\Engine;
				$service->setTempDirectory('D:\Server3\OSPanel\home\nettedemo\nettedemo/temp/cache/latte');
				$service->setAutoRefresh(true);
				$service->setStrictTypes(true);
				$service->setStrictParsing(true);
				$service->enablePhpLinter(null);
				$service->setLocale(null);
				func_num_args() && $service->addExtension(new Nette\Bridges\ApplicationLatte\UIExtension(func_get_arg(0)));
				$service->addExtension(new Nette\Bridges\CacheLatte\CacheExtension($this->container->getService('cache.storage')));
				$service->addExtension(new Nette\Bridges\FormsLatte\FormsExtension);
				$service->addExtension(new App\Presentation\Accessory\LatteExtension);
				$service->addExtension($this->container->getService('translation.latte.extension'));
				return $service;
			}
		};
	}


	public function createServiceLatte__templateFactory(): Nette\Bridges\ApplicationLatte\TemplateFactory
	{
		$service = new Nette\Bridges\ApplicationLatte\TemplateFactory(
			$this->getService('latte.latteFactory'),
			$this->getService('http.request'),
			$this->getService('security.user'),
			$this->getService('cache.storage'),
			null,
		);
		Nette\Bridges\ApplicationDI\LatteExtension::initLattePanel($service, $this->getService('tracy.bar'), false);
		return $service;
	}


	public function createServiceMail__mailer(): Nette\Mail\Mailer
	{
		return new Nette\Mail\SendmailMailer;
	}


	public function createServiceSecurity__passwords(): Nette\Security\Passwords
	{
		return new Nette\Security\Passwords;
	}


	public function createServiceSecurity__user(): Nette\Security\User
	{
		$service = new Nette\Security\User($this->getService('security.userStorage'), $this->getService('04'));
		$this->getService('tracy.bar')->addPanel(new Nette\Bridges\SecurityTracy\UserPanel($service));
		return $service;
	}


	public function createServiceSecurity__userStorage(): Nette\Security\UserStorage
	{
		return new Nette\Bridges\SecurityHttp\SessionStorage($this->getService('session.session'));
	}


	public function createServiceSession__session(): Nette\Http\Session
	{
		$service = new Nette\Http\Session($this->getService('http.request'), $this->getService('http.response'));
		$service->setOptions(['cookieSamesite' => 'Lax']);
		return $service;
	}


	public function createServiceTracy__bar(): Tracy\Bar
	{
		return Tracy\Debugger::getBar();
	}


	public function createServiceTracy__blueScreen(): Tracy\BlueScreen
	{
		return Tracy\Debugger::getBlueScreen();
	}


	public function createServiceTracy__logger(): Tracy\ILogger
	{
		return Tracy\Debugger::getLogger();
	}


	public function createServiceTranslation__configCacheFactory(): Symfony\Component\Config\ConfigCacheFactory
	{
		return new Symfony\Component\Config\ConfigCacheFactory(true);
	}


	public function createServiceTranslation__fallbackResolver(): Contributte\Translation\FallbackResolver
	{
		return new Contributte\Translation\FallbackResolver;
	}


	public function createServiceTranslation__latte__extension(): Contributte\Translation\Latte\TranslatorExtension
	{
		return new Contributte\Translation\Latte\TranslatorExtension($this->getService('translation.translator'));
	}


	public function createServiceTranslation__latte__filters(): Contributte\Translation\Latte\Filters
	{
		return new Contributte\Translation\Latte\Filters($this->getService('translation.translator'));
	}


	public function createServiceTranslation__loaderNeon(): Contributte\Translation\Loaders\Neon
	{
		return new Contributte\Translation\Loaders\Neon;
	}


	public function createServiceTranslation__localeResolver(): Contributte\Translation\LocaleResolver
	{
		$service = new Contributte\Translation\LocaleResolver($this);
		$service->addResolver('Contributte\Translation\LocalesResolvers\Router');
		return $service;
	}


	public function createServiceTranslation__localeResolverRouter(): Contributte\Translation\LocalesResolvers\Router
	{
		return new Contributte\Translation\LocalesResolvers\Router($this->getService('http.request'), $this->getService('01'));
	}


	public function createServiceTranslation__tracyPanel(): Contributte\Translation\Tracy\Panel
	{
		$service = new Contributte\Translation\Tracy\Panel($this->getService('translation.translator'));
		$service->addLocaleResolver($this->getService('translation.localeResolverRouter'));
		$service->addResource('D:\Server3\OSPanel\home\nettedemo\nettedemo\app\lang\en\locale.en.neon', 'en', 'locale');
		return $service;
	}


	public function createServiceTranslation__translator(): Contributte\Translation\Translator
	{
		$service = new Contributte\Translation\Translator(
			$this->getService('translation.localeResolver'),
			$this->getService('translation.fallbackResolver'),
			'en',
			'D:\Server3\OSPanel\home\nettedemo\nettedemo/temp/cache/translation',
			true,
			[],
		);
		$service->setLocalesWhitelist(['en', 'cs', 'sk', 'pl']);
		$service->setConfigCacheFactory($this->getService('translation.configCacheFactory'));
		$service->setFallbackLocales(['en_US']);
		$service->returnOriginalMessage = false;
		$service->addLoader('neon', $this->getService('translation.loaderNeon'));
		$service->addResource('neon', 'D:\Server3\OSPanel\home\nettedemo\nettedemo\app\lang\en\locale.en.neon', 'en', 'locale');
		return $service;
	}


	public function initialize(): void
	{
		// di.
		(function () {
			$this->getService('tracy.bar')->addPanel(new Nette\Bridges\DITracy\ContainerPanel($this));
		})();
		// http.
		(function () {
			$response = $this->getService('http.response');
			$response->setHeader('X-Powered-By', 'Nette Framework 3');
			$response->setHeader('Content-Type', 'text/html; charset=utf-8');
			$response->setHeader('X-Frame-Options', 'SAMEORIGIN');
			Nette\Http\Helpers::initCookie($this->getService('http.request'), $response);
		})();
		// session.
		(function () {
			$this->getService('session.session')->autoStart(false);
		})();
		// tracy.
		(function () {
			if (!Tracy\Debugger::isEnabled()) { return; }
			$logger = $this->getService('tracy.logger');
			if ($logger instanceof Tracy\Logger) $logger->mailer = [
				new Tracy\Bridges\Nette\MailSender(
					$this->getService('mail.mailer'),
					null,
					$this->getByType('Nette\Http\Request', false)?->getUrl()->getHost(),
				),
				'send',
			];
		})();
		$this->getService('tracy.bar')->addPanel($this->getService('translation.tracyPanel'));
	}
}
