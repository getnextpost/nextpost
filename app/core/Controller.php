<?php
/**
 * Controller
 */
class Controller
{   
    /**
     * Assosiative array
     * Key: will be converted to variable for view
     * Value: value of the variable with name Key
     * @var array
     */
    protected $variables;

    /**
     * Initialize variables
     * @param array $variables  [description]
     */
    public function __construct($variables = array())
    {
        $this->variables = array();
    }


    /**
     * Get model
     * @param  string $name name of model
     * @param  array|string $args Array of arguments for model constructor
     * @return null|mixed       
     */
    public static function model($name, $args=array())
    {
        if (file_exists(APPPATH."/models/".$name."Model.php")) {
            require_once APPPATH."/models/".$name."Model.php";

            if (!is_array($args)) {
                $args = array($args);
            }

            $reflector = new ReflectionClass($name."Model");
            return $reflector->newInstanceArgs($args);
        }

        return null;
    }

    /**
     * View
     * @param  string $view name of view file
     * @param  mixed $data 
     * @return void       
     */
    public function view($view, $context = "app")
    {
        foreach ($this->variables as $key => $value) {
            ${$key} = $value;
        }

        switch ($context) {
            case "app":
                $path = APPPATH."/views/".$view.".php";
                break;

            case "site":
                $path = active_theme_path() . "/" . $view .".php";
                break;
        }


        require_once $path;
    }


    /**
     * Set new variable for view.
     * @param string $name  Name of the variable.
     * @param mixed $value 
     */
    public function setVariable($name, $value)
    {
        $this->variables[$name] = $value;
        return $this;
    }


    /**
     * Get variable
     * @param  string $name Name of the varaible.
     * @return mixed       
     */
    public function getVariable($name)
    {
        return isset($this->variables[$name]) ? $this->variables[$name] : null;
    }
}
