"""Сложение чисел, переданных через аргументы командной строки."""

import sys

from my_sum import my_sum


def parse_number(value):
    """Преобразует строку в int, а если это невозможно — в float."""
    try:
        return int(value)
    except ValueError:
        return float(value)


def main(argv=None):
    """Складывает аргументы и выводит результат на стандартный вывод."""
    arguments = sys.argv[1:] if argv is None else argv
    print(my_sum(*(parse_number(value) for value in arguments)))


if __name__ == "__main__":
    main()
