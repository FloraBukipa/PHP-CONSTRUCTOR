# PHP-CONSTRUCTOR
In PHP, a constructor is a special method within a class that is automatically executed when a new object of that class is created. Its primary purpose is to initialize the object's properties or perform any necessary setup tasks at the time of object instantiation.
Key Characteristics of PHP Constructors:
Naming Convention: In PHP 5 and later, the constructor method is named __construct(). This is a "magic method" recognized by PHP.
Automatic Execution: When you use the new keyword to create an instance of a class, the __construct() method of that class is automatically called.
Initialization: Constructors are commonly used to assign initial values to an object's properties, ensuring the object is in a valid and usable state immediately after creation.
Parameters: Constructors can accept parameters, allowing you to pass in data during object creation to customize the initial state of the object.
Inheritance: When a class extends another class, the child class's constructor does not automatically call the parent class's constructor. You must explicitly call parent::__construct() within the child's constructor if you want the parent's initialization logic to run.

