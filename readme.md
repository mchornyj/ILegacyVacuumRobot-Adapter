## Introduction
Here is an example of implementation of an adapter class for the ILegacyVacuumRobot interface.
The input data and solution are in file **src/index.php**, and the tests are in **tests/ApplicationTest.php**.

## Build commands
``` shell
    docker compose build
    docker compose up -d
```

## Attach to container
``` shell
    docker compose exec php bash
```

## Execute commands
``` shell
    vendor/bin/phpunit tests/ApplicationTest.php --bootstrap tests/bootstrap.php --testdox
```

or simply the command via composer alias:

``` shell
    composer tests
```