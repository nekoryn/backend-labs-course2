"""Числа Фибоначчи и их кубы."""


def cube(number):
    """Возвращает куб числа."""
    return number ** 3


def fibonacci(n):
    """Возвращает список первых n чисел Фибоначчи, начиная с нуля."""
    numbers = []
    current, following = 0, 1
    for _ in range(n):
        numbers.append(current)
        current, following = following, current + following
    return numbers


def main():
    n = int(input())
    print(list(map(cube, fibonacci(n))))


if __name__ == "__main__":
    main()
