<?php 
/**
 * Main app
 */
class App
{
    protected $router;
    protected $controller;
    protected $method;
    protected $params;

    /**
     * summary
     */
    public function __construct()
    {
        $this->setRouter(new AltoRouter);
    }


    /**
     * Set router
     * @param AltoRouter $router
     */
    public function setRouter(AltoRouter $router)
    {
        $this->router = $router;
        return $this;
    }

    /**
     * Get router
     * @return AltoRouter 
     */
    public function getRouter()
    {
        return $this->router;
    }


    /**
     * Define ACTIVE_LANG constant
     * Include languge strings
     */
    private function i18n()
    {   
        $Translator = new Gettext\Translator;

        $active_lang = Config::get("default_applang");
        if (isset($this->url_params["lang"])) {
            $active_lang = $this->url_params["lang"];
        } else if (isset($_COOKIE["lang"])) {
            $active_lang = $_COOKIE["lang"];
        }

        if (!array_key_exists($active_lang, Config::get("applangs"))) {
            $active_lang = Config::get("default_applang");
        }

        define("ACTIVE_LANG", $active_lang);
        @setcookie("lang", ACTIVE_LANG, time()+30 * 86400,"/");

        $applangs = Config::get("applangs");
        $code = $applangs[ACTIVE_LANG]["code"];
        $path = APPPATH."/locale/".$code."/messages.po";
        if (file_exists($path)) {
            $translations = Gettext\Translations::fromPoFile($path);
            $Translator->loadTranslations($translations);
        }

        $Translator->register(); // Register global funstions
    }


    /**
     * Check and get authorized user data
     * Define $AuthUser variable
     */
    private function auth()
    {
        $AuthUser = null;
        if (Input::cookie("nplh")) {
            $hash = explode(".", Input::cookie("nplh"), 2);

            if (count($hash) == 2) {
                $User = Controller::Model("User", (int)$hash[0]);

                if (
                    $User->isAvailable() &&
                    $User->get("is_active") == 1 &&
                    md5($User->get("password")) == $hash[1]
                ) {
                    $AuthUser = $User;
                }
            }
        }

        return $AuthUser;
    }


    /**
     * Create database connection
     * @return App 
     */
    public function db()
    {
        $config = array(
                    'driver'    => 'mysql', 
                    'host'      => DB_HOST,
                    'database'  => DB_NAME,
                    'username'  => DB_USER,
                    'password'  => DB_PASS,
                    'charset'   => DB_ENCODING,
                    'options'   => array( 
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                    ),
                );

        new \Pixie\Connection('mysql', $config, 'DB');
        return $this;
    }


    /**
     * Process
     */
    public function process()
    {
        /**
         * Create database connection
         */
        $this->db();

        /**
         * Init. locales
         */
        $this->i18n();

        /**
         * Get/match route
         * @var array
         */
        $route = $this->router->match();

        if ($route) {
            $controller = $route["target"]."Controller";
        } else {
            header("HTTP/1.0 404 Not Found");
            $controller = "IndexController";
        }


        $this->controller = new $controller;
        $this->controller
            ->setVariable("Route", $route)
            ->setVariable("AuthUser", $this->auth())
            ->process();
    }
}