"""Форматирование имён и стабильная сортировка людей по возрасту."""

from functools import wraps


def person_lister(format_function):
    """Декоратор, передающий функции людей в порядке возрастания возраста."""
    @wraps(format_function)
    def inner(people):
        ordered_people = sorted(people, key=lambda person: int(person[2]))
        return [format_function(person) for person in ordered_people]

    return inner


@person_lister
def name_format(person):
    """Форматирует одного человека; декоратор сортирует входной список."""
    title = "Mr." if person[3] == "M" else "Ms."
    return f"{title} {person[0]} {person[1]}"


def format_people(people):
    """Возвращает отсортированные и отформатированные имена людей."""
    return name_format(people)


def main():
    count = int(input())
    people = [input().split() for _ in range(count)]
    print(*name_format(people), sep="\n")


if __name__ == "__main__":
    main()
