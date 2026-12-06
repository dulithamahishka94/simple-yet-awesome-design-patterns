# Blog Examples

This repository holds the working code from the [Design Patterns 101](https://dulitharajapaksha.com/series/design-patterns-101) series. The series is on [Simple Yet Awesome](https://dulitharajapaksha.com).

Simple Yet Awesome is the blog of Dulitha Rajapaksha. It explains Laravel, PHP and software design with short, practical examples. Most examples happen in the Banana Republic, a small island country. It has a central bank, a ferry service, a night market and a president who talks too much.

Each article in the series explains one design pattern. A design pattern is a known, reusable solution to a common design problem. This repository puts the code of each article in a Laravel project, so you can run it and change it.

## Design patterns in this repository

Each pattern is one domain. A domain is a folder in `app/Domains` that holds all the classes of one pattern.

### Creational patterns

These patterns control how objects are made.

| Pattern | Domain | Article |
| --- | --- | --- |
| Singleton | `app/Domains/Singleton` | [Singleton Design Pattern](https://dulitharajapaksha.com/singleton-design-pattern) |
| Factory Method | `app/Domains/FactoryMethod` | [Factory Method Design Pattern: Banana Post Needs a Boat](https://dulitharajapaksha.com/factory-method-design-pattern) |
| Abstract Factory | `app/Domains/AbstractFactory` | [Abstract Factory Design Pattern: The Festival Issued the Wrong Map](https://dulitharajapaksha.com/abstract-factory-design-pattern) |
| Builder | `app/Domains/Builder` | [Builder Design Pattern: Banana Republic Packs for the Rain](https://dulitharajapaksha.com/builder-design-pattern) |
| Prototype | `app/Domains/Prototype` | [Prototype Design Pattern: Please Stop Rewriting the Festival Permit](https://dulitharajapaksha.com/prototype-design-pattern) |

### Structural patterns

These patterns control how objects fit together.

| Pattern | Domain | Article |
| --- | --- | --- |
| Adapter | `app/Domains/Adapter` | [Adapter Design Pattern](https://dulitharajapaksha.com/adapter-design-pattern) |
| Decorator | `app/Domains/Decorator` | [Decorator Design Pattern](https://dulitharajapaksha.com/decorator-design-pattern) |
| Bridge | `app/Domains/Bridge` | [Bridge Design Pattern: Banana Republic Has Too Many Ways to Shout](https://dulitharajapaksha.com/bridge-design-pattern) |
| Composite | `app/Domains/Composite` | [Composite Design Pattern: The Treasury Wants One Total](https://dulitharajapaksha.com/composite-design-pattern) |
| Facade | `app/Domains/Facade` | [Facade Design Pattern: One Desk for a Banana Republic Holiday](https://dulitharajapaksha.com/facade-design-pattern) |
| Flyweight | `app/Domains/Flyweight` | [Flyweight Design Pattern: Fifty Thousand Badges, Three Designs](https://dulitharajapaksha.com/flyweight-design-pattern) |
| Proxy | `app/Domains/Proxy` | [Proxy Design Pattern: The Archive Has a Receptionist Now](https://dulitharajapaksha.com/proxy-design-pattern) |

### Behavioral patterns

These patterns control how objects share work and talk to each other.

| Pattern | Domain | Article |
| --- | --- | --- |
| Observer | `app/Domains/Observer` | [Observer Design Pattern](https://dulitharajapaksha.com/observer-design-pattern) |
| Strategy | `app/Domains/Strategy` | [Strategy Design Pattern](https://dulitharajapaksha.com/strategy-design-pattern) |
| State | `app/Domains/State` | [State Design Pattern](https://dulitharajapaksha.com/state-design-pattern) |
| Chain of Responsibility | `app/Domains/ChainOfResponsibility` | [Chain of Responsibility: Who Can Approve the Banana Budget?](https://dulitharajapaksha.com/chain-of-responsibility-design-pattern) |
| Command | `app/Domains/Command` | [Command Design Pattern: The Theatre Wants Its Undo Button](https://dulitharajapaksha.com/command-design-pattern) |
| Interpreter | `app/Domains/Interpreter` | [Interpreter Design Pattern: Who Gets the Banana Farming Grant?](https://dulitharajapaksha.com/interpreter-design-pattern) |
| Iterator | `app/Domains/Iterator` | [Iterator Design Pattern: Walk the Banana Library Without Its Keys](https://dulitharajapaksha.com/iterator-design-pattern) |
| Mediator | `app/Domains/Mediator` | [Mediator Design Pattern: Everybody Stop Calling the Tugboat](https://dulitharajapaksha.com/mediator-design-pattern) |
| Memento | `app/Domains/Memento` | [Memento Design Pattern: Undo the President's Last Sentence](https://dulitharajapaksha.com/memento-design-pattern) |
| Template Method | `app/Domains/TemplateMethod` | [Template Method Design Pattern: Every Inspector Must Follow the Steps](https://dulitharajapaksha.com/template-method-design-pattern) |
| Visitor | `app/Domains/Visitor` | [Visitor Design Pattern: The Museum Has Another Report Request](https://dulitharajapaksha.com/visitor-design-pattern) |

## Requirements

- PHP 8.4 or later, with the `pdo_sqlite` extension. The Singleton example opens an in-memory SQLite database.
- Composer.

## Installation

```bash
git clone <repository-url> blog-examples
cd blog-examples
composer install
cp .env.example .env
php artisan key:generate
```

## Run a pattern

To list all patterns, run this command:

```bash
php artisan pattern:run
```

To run one pattern, give its name:

```bash
php artisan pattern:run factory-method
```

To run all patterns, one after another, use the `--all` option:

```bash
php artisan pattern:run --all
```

## Run the tests

```bash
php artisan test
```

Each domain has a test in `tests/Feature/Domains`. The test runs the example from the article and makes sure that it prints the same output that the article shows. Some tests also cover rules that the article explains, for example that a Memento snapshot cannot restore a different draft.

## How a domain is organized

Each domain uses the namespace `App\Domains\<Pattern>`. It has one file for each class or interface from the article, and a `Demo` class. The `Demo` class holds the usage code from the end of the article.

For example, the Factory Method domain has these files:

```text
app/Domains/FactoryMethod/
├── BicycleCourier.php
├── BoatCourier.php
├── Courier.php
├── Demo.php
├── IslandOffice.php
├── MainlandOffice.php
└── PostOffice.php
```

## Differences from the articles

The class code is the same as the code in the articles. The articles show each example as one script, so this repository adds a namespace and a `declare(strict_types=1)` line to each file.

The six older articles (Observer, Adapter, Strategy, Decorator, Singleton and State) show some code that does not run as written. This repository changes that code as follows:

- Singleton: `new PDO()` needs a connection string, so the example uses `new PDO('sqlite::memory:')`. `getConnection()` returned `$this->conn`, which does not exist. It now returns `$this->connection`.
- Observer: the article leaves `removeBank()` empty. This repository removes the bank from the list. The bank output uses a new line in place of the HTML `<br>` tag.
- State: the article leaves each state empty, with a comment only. Each state now prints one line that says what the comment says.
- Decorator: the demo prints the order details and the total on separate lines.
