# TestHub

TestHub is a work-in-progress app for organizing test suites, test cases, and steps. I'm building it to learn Domain-Driven Design (DDD) by modeling workflows I encounter in QA.

I'm reading *Learning Domain-Driven Design* by Vlad Khononov and using TestHub to put the ideas into practice as I go.

<img src="./docs/imgs/book.png" alt="Cover of the Brazilian edition of Learning Domain-Driven Design by Vlad Khononov" width="180" />

Big thanks to [@RafaelSandrigo](https://github.com/RafaelSandrigo) for lending me his copy of the book!

## What I'm learning

### Value Objects

Value objects are my favorite part so far. In TestHub, `Email` checks the address format and normalizes it to lowercase when it's created. I like how that gives the registration flow a value that already follows the domain's rules.

### Commands and Handlers

I'm using commands and handlers to give each use case a clear entry point. `RegisterUserCommand` carries the registration data, and `RegisterUserHandler` coordinates the use case. The `User` entity creates the initial user state and records a `UserRegistered` domain event.

### Aggregates

The `Project` aggregate is where I'm exploring how to keep business rules close to the state they protect. It controls changes to its membership, prevents duplicate members, and keeps the project owner from being removed.

## Current status

Project creation and user registration are in progress. Test suite, case, and step management are planned.

The app uses Symfony and Doctrine ORM.