"""Нормализация, сортировка и форматирование номеров телефонов."""

from functools import wraps


def normalize_phone_number(phone):
    """Возвращает десятизначный номер без префикса 8, +7 или 0."""
    value = str(phone).strip()
    if value.startswith("+7"):
        national_number = value[2:]
    elif len(value) == 11 and value[0] in ("8", "0"):
        national_number = value[1:]
    else:
        national_number = value

    if (
        len(national_number) != 10
        or not national_number.isascii()
        or not national_number.isdigit()
    ):
        raise ValueError(f"некорректный номер телефона: {phone}")
    return national_number


def format_phone_number(phone):
    """Возвращает номер в формате +7 (xxx) xxx-xx-xx."""
    number = normalize_phone_number(phone)
    return f"+7 ({number[:3]}) {number[3:6]}-{number[6:8]}-{number[8:]}"


def sort_phone_numbers(phones):
    """Возвращает отсортированный список отформатированных номеров."""
    national_numbers = sorted(normalize_phone_number(phone) for phone in phones)
    return [format_phone_number(number) for number in national_numbers]


def wrapper(format_function):
    """Декоратор из заготовки: форматирует номера перед сортировкой."""
    @wraps(format_function)
    def inner(phones):
        return format_function([format_phone_number(phone) for phone in phones])

    return inner


@wrapper
def sort_phone(phones):
    """Возвращает отсортированные телефоны, переданные декоратором."""
    return sorted(phones)


def main():
    count = int(input())
    phones = [input().strip() for _ in range(count)]
    print(*sort_phone(phones), sep="\n")


if __name__ == "__main__":
    main()
