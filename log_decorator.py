"""Декоратор для записи информации о вызовах функций в файл."""

from datetime import datetime
from functools import wraps


def function_logger(file_path):
    """Возвращает декоратор, добавляющий записи о вызовах в указанный файл."""
    def decorator(function):
        @wraps(function)
        def wrapper(*args, **kwargs):
            started_at = datetime.now()
            result = function(*args, **kwargs)
            finished_at = datetime.now()
            duration = finished_at - started_at

            with open(file_path, "a", encoding="utf-8") as log_file:
                print(function.__name__, file=log_file)
                print(started_at, file=log_file)
                if args:
                    print(args, file=log_file)
                if kwargs:
                    print(kwargs, file=log_file)
                print(result if result is not None else "-", file=log_file)
                print(finished_at, file=log_file)
                print(duration, file=log_file)

            return result

        return wrapper

    return decorator


if __name__ == "__main__":
    @function_logger("test.log")
    def greeting_format(name):
        return f"Hello, {name}!"

    greeting_format("John")
