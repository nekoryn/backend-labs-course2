"""Сортировка файлов директории по расширению и имени."""

import os
import sys


def sort_files(directory):
    """Возвращает имена файлов, сгруппированные по расширению и отсортированные."""
    filenames = [
        name
        for name in os.listdir(directory)
        if os.path.isfile(os.path.join(directory, name))
    ]
    return sorted(filenames, key=lambda name: (os.path.splitext(name)[1], name))


def main(argv=None):
    """Выводит отсортированный список файлов из указанной директории."""
    arguments = sys.argv[1:] if argv is None else argv
    directory = arguments[0]
    for filename in sort_files(directory):
        print(filename)


if __name__ == "__main__":
    main()
