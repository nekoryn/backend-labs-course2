"""Проверка и фильтрация адресов электронной почты."""

import re


EMAIL_PATTERN = re.compile(
    r"[A-Za-z0-9_-]+@[A-Za-z0-9]+\.[A-Za-z]{1,3}"
)


def fun(email):
    """Возвращает True, если email соответствует правилам из условия."""
    return EMAIL_PATTERN.fullmatch(email) is not None


def filter_mail(emails):
    """Возвращает только корректные адреса, сохраняя их исходный порядок."""
    return list(filter(fun, emails))


def filter_emails(emails):
    """Возвращает отсортированный список корректных адресов."""
    return sorted(filter_mail(emails))


def main():
    count = int(input())
    emails = [input().strip() for _ in range(count)]
    print(filter_emails(emails))


if __name__ == "__main__":
    main()
