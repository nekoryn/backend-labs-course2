"""Рекурсивный поиск файла и вывод его первых пяти строк."""

from itertools import islice
import os
import sys


def find_file(filename, start_dir=None):
    """Ищет filename рекурсивно и возвращает путь к нему или None."""
    if start_dir is None:
        start_dir = os.path.dirname(os.path.abspath(__file__))
    start_dir = os.path.abspath(start_dir)

    for root, directories, files in os.walk(start_dir):
        directories.sort()
        files.sort()
        if filename in files:
            return os.path.join(root, filename)
    return None


def read_first_lines(file_path, count=5):
    """Возвращает до count первых строк файла без символов перевода строки."""
    with open(file_path, "r", encoding="utf-8") as source:
        return [line.rstrip("\r\n") for line in islice(source, count)]


def main(argv=None):
    """Выполняет поиск относительно каталога, содержащего эту программу."""
    arguments = sys.argv[1:] if argv is None else argv
    filename = arguments[0]
    file_path = find_file(filename)

    if file_path is None:
        print(f"Файл {filename} не найден")
        return

    for line in read_first_lines(file_path):
        print(line)


if __name__ == "__main__":
    main()
