# Design Patterns Tutorial

## What are Design Patterns?

Design patterns are **reusable solutions** to common problems in software design. They're not finished code, but **templates** for how to solve problems in a way that's both efficient and maintainable.

### Why are they important?

1. **Proven Solutions**: Tested and proven development paradigms
2. **Code Reusability**: Avoid reinventing the wheel
3. **Maintainability**: Clean, organized code structure
4. **Team Communication**: Common vocabulary for developers
5. **Scalability**: Patterns that grow with your application

---

## 🏗️ MVC Architecture Pattern

**MVC** (Model-View-Controller) is the foundation of modern web applications.

### Components:

```php
// Model - Handles data and business logic
class UserModel {
    /**
     * Example of Active Record pattern within MVC
     * Handles all data operations for users
     */
    private $db;
    
    public function __construct() {
        $this->db = getDBConnection();
    }
    
    public function getUser($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}

// View - Handles presentation layer
class UserView {
    /**
     * Template Method pattern for rendering views
     * Separates presentation logic from business logic
     */
    public function renderProfile($userData) {
        echo "<h1>Welcome, {$userData['name']}!</h1>";
        echo "<p>Email: {$userData['email']}</p>";
    }
}

// Controller - Mediates between Model and View
class UserController {
    /**
     * Front Controller pattern handling user requests
     * Coordinates between model and view
     */
    private $model;
    private $view;
    
    public function __construct() {
        $this->model = new UserModel();
        $this->view = new UserView();
    }
    
    public function showProfile($userId) {
        $userData = $this->model->getUser($userId);
        $this->view->renderProfile($userData);
    }
}
```

---

## 🧩 Common PHP Design Patterns

### 1. Singleton Pattern

**Purpose**: Ensure a class has only one instance and provide global access to it.

```php
class DatabaseConnection {
    /**
     * Singleton Pattern Implementation
     * 
     * Why use it?
     * - Prevents multiple database connections
     * - Saves resources
     * - Global access point
     * 
     * Key characteristics:
     * - Private constructor
     * - Static instance variable
     * - Static getInstance() method
     */
    private static $instance = null;
    private $connection;
    
    // Private constructor prevents direct instantiation
    private function __construct() {
        $this->connection = new PDO('mysql:host=localhost;dbname=test', 'user', 'pass');
    }
    
    // Static method to get the single instance
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new DatabaseConnection();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    // Prevent cloning of the instance
    private function __clone() {}
}

// Usage
$db = DatabaseConnection::getInstance()->getConnection();
```

### 2. Factory Pattern

**Purpose**: Create objects without specifying the exact class of object that will be created.

```php
interface Logger {
    public function log($message);
}

class FileLogger implements Logger {
    public function log($message) {
        file_put_contents('app.log', $message, FILE_APPEND);
    }
}

class DatabaseLogger implements Logger {
    public function log($message) {
        // Log to database
    }
}

class LoggerFactory {
    /**
     * Factory Pattern Implementation
     * 
     * Why use it?
     * - Centralizes object creation logic
     * - Easy to add new logger types
     * - Decouples code from concrete implementations
     * 
     * Use when:
     * - You don't know beforehand what type of object you need
     * - Object creation logic is complex
     * - You want to centralize object creation
     */
    public static function createLogger($type) {
        switch ($type) {
            case 'file':
                return new FileLogger();
            case 'database':
                return new DatabaseLogger();
            default:
                throw new Exception("Unknown logger type: $type");
        }
    }
}

// Usage
$logger = LoggerFactory::createLogger('file');
$logger->log("This is a log message");
```

### 3. Strategy Pattern

**Purpose**: Define a family of algorithms, encapsulate each one, and make them interchangeable.

```php
interface PaymentStrategy {
    public function pay($amount);
}

class CreditCardPayment implements PaymentStrategy {
    /**
     * Concrete strategy for credit card payments
     * Implements the specific algorithm for credit card processing
     */
    public function pay($amount) {
        echo "Paying $amount using Credit Card\n";
        // Actual credit card processing logic
    }
}

class PayPalPayment implements PaymentStrategy {
    public function pay($amount) {
        echo "Paying $amount using PayPal\n";
        // Actual PayPal processing logic
    }
}

class PaymentContext {
    /**
     * Strategy Pattern Context
     * 
     * Why use it?
     * - Allows changing algorithms at runtime
     * - Eliminates conditional statements
     * - Open/Closed Principle: Easy to add new strategies
     * 
     * Components:
     * - Strategy interface
     * - Concrete strategies
     * - Context that uses a strategy
     */
    private $strategy;
    
    public function __construct(PaymentStrategy $strategy) {
        $this->strategy = $strategy;
    }
    
    public function setStrategy(PaymentStrategy $strategy) {
        $this->strategy = $strategy;
    }
    
    public function executePayment($amount) {
        return $this->strategy->pay($amount);
    }
}

// Usage
$payment = new PaymentContext(new CreditCardPayment());
$payment->executePayment(100);

// Switch strategy at runtime
$payment->setStrategy(new PayPalPayment());
$payment->executePayment(200);
```

### 4. Observer Pattern

**Purpose**: Define a one-to-many dependency between objects so that when one object changes state, all its dependents are notified.

```php
interface Subject {
    public function attach(Observer $observer);
    public function detach(Observer $observer);
    public function notify();
}

interface Observer {
    public function update(Subject $subject);
}

class Newsletter implements Subject {
    /**
     * Observable subject that maintains a list of observers
     * Notifies them when something interesting happens
     */
    private $observers = [];
    private $latestNews;
    
    public function attach(Observer $observer) {
        $this->observers[] = $observer;
    }
    
    public function detach(Observer $observer) {
        $key = array_search($observer, $this->observers);
        if ($key !== false) {
            unset($this->observers[$key]);
        }
    }
    
    public function notify() {
        foreach ($this->observers as $observer) {
            $observer->update($this);
        }
    }
    
    public function publishNews($news) {
        $this->latestNews = $news;
        $this->notify();
    }
    
    public function getLatestNews() {
        return $this->latestNews;
    }
}

class EmailSubscriber implements Observer {
    /**
     * Concrete observer that reacts to subject's changes
     * Implements the update method to handle notifications
     */
    public function update(Subject $subject) {
        $news = $subject->getLatestNews();
        echo "Sending email with news: $news\n";
    }
}

// Usage
$newsletter = new Newsletter();
$newsletter->attach(new EmailSubscriber());
$newsletter->publishNews("New PHP version released!");
```

### 5. Decorator Pattern

**Purpose**: Add new functionality to an existing object without altering its structure.

```php
interface Coffee {
    public function getCost();
    public function getDescription();
}

class SimpleCoffee implements Coffee {
    public function getCost() {
        return 5;
    }
    
    public function getDescription() {
        return "Simple coffee";
    }
}

class CoffeeDecorator implements Coffee {
    /**
     * Decorator Pattern Base Class
     * 
     * Why use it?
     * - Adds functionality without subclassing
     * - Flexible alternative to inheritance
     * - Follows Open/Closed Principle
     * 
     * Components:
     * - Component interface
     * - Concrete component
     * - Decorator base class
     * - Concrete decorators
     */
    protected $coffee;
    
    public function __construct(Coffee $coffee) {
        $this->coffee = $coffee;
    }
    
    public function getCost() {
        return $this->coffee->getCost();
    }
    
    public function getDescription() {
        return $this->coffee->getDescription();
    }
}

class MilkDecorator extends CoffeeDecorator {
    public function getCost() {
        return $this->coffee->getCost() + 2;
    }
    
    public function getDescription() {
        return $this->coffee->getDescription() . ", milk";
    }
}

class SugarDecorator extends CoffeeDecorator {
    public function getCost() {
        return $this->coffee->getCost() + 1;
    }
    
    public function getDescription() {
        return $this->coffee->getDescription() . ", sugar";
    }
}

// Usage
$coffee = new SimpleCoffee();
echo $coffee->getDescription() . ": $" . $coffee->getCost() . "\n";

$coffee = new MilkDecorator($coffee);
echo $coffee->getDescription() . ": $" . $coffee->getCost() . "\n";

$coffee = new SugarDecorator($coffee);
echo $coffee->getDescription() . ": $" . $coffee->getCost() . "\n";
```

---

## 🎯 When to Use Which Pattern?

### Singleton
- **Use when**: You need exactly one instance of a class (database connection, logger, configuration)
- **Avoid when**: It creates hidden dependencies and makes testing difficult

### Factory
- **Use when**: Object creation logic is complex or needs to be centralized
- **Avoid when**: Simple object creation that doesn't need abstraction

### Strategy
- **Use when**: You have multiple algorithms for a task and want to switch between them
- **Avoid when**: Only one algorithm will ever be used

### Observer
- **Use when**: Objects need to be notified of changes in other objects
- **Avoid when**: Simple one-to-one relationships

### Decorator
- **Use when**: You need to add functionality to objects dynamically
- **Avoid when**: Inheritance would be simpler and more appropriate

---

## 🏆 Best Practices

1. **Don't over-engineer**: Use patterns only when they solve real problems
2. **Keep it simple**: Sometimes simple code is better than "pattern-ful" code
3. **Understand the problem**: Choose patterns based on requirements, not trends
4. **Refactor gradually**: Introduce patterns as the codebase grows
5. **Document patterns**: Comment which patterns you're using and why

---

## 📚 Further Learning

### Books
- "Design Patterns: Elements of Reusable Object-Oriented Software" (Gang of Four)
- "Head First Design Patterns"
- "Patterns of Enterprise Application Architecture"

### Online Resources
- [Refactoring Guru](https://refactoring.guru/design-patterns)
- [PHP Design Patterns](https://designpatternsphp.readthedocs.io/)
- [SourceMaking](https://sourcemaking.com/design_patterns)

### Practice Projects
1. Implement a caching system with Strategy pattern
2. Build a notification system with Observer pattern
3. Create a validation system with Chain of Responsibility
4. Develop a report generator with Factory pattern

---

## 🎓 Conclusion

Design patterns are **tools**, not rules. They provide:

- **Solutions** to common problems
- **Vocabulary** for team communication
- **Structure** for maintainable code
- **Flexibility** for future changes

Remember: **The best pattern is the one that makes your code cleaner, more maintainable, and easier to understand.**