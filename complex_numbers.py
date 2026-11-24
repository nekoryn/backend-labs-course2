"""Класс комплексного числа и основные арифметические операции."""

import math


class Complex:
    """Комплексное число с действительной и мнимой частями."""

    def __init__(self, real, imaginary):
        self.real = real
        self.imaginary = imaginary

    def __add__(self, other):
        return Complex(
            self.real + other.real,
            self.imaginary + other.imaginary,
        )

    def __sub__(self, other):
        return Complex(
            self.real - other.real,
            self.imaginary - other.imaginary,
        )

    def __mul__(self, other):
        return Complex(
            self.real * other.real - self.imaginary * other.imaginary,
            self.real * other.imaginary + self.imaginary * other.real,
        )

    def __truediv__(self, other):
        denominator = other.real ** 2 + other.imaginary ** 2
        if denominator == 0:
            raise ZeroDivisionError("деление на нулевое комплексное число")
        return Complex(
            (self.real * other.real + self.imaginary * other.imaginary)
            / denominator,
            (self.imaginary * other.real - self.real * other.imaginary)
            / denominator,
        )

    def mod(self):
        """Возвращает модуль как действительное комплексное число."""
        return Complex(math.hypot(self.real, self.imaginary), 0.0)

    def __abs__(self):
        return math.hypot(self.real, self.imaginary)

    @staticmethod
    def _without_negative_zero(value):
        return 0.0 if round(value, 2) == 0 else value

    def __str__(self):
        real = self._without_negative_zero(self.real)
        imaginary = self._without_negative_zero(self.imaginary)
        sign = "+" if imaginary >= 0 else "-"
        return f"{real:.2f}{sign}{abs(imaginary):.2f}i"


def main():
    c = Complex(*map(float, input().split()))
    d = Complex(*map(float, input().split()))
    print(c + d)
    print(c - d)
    print(c * d)
    print(c / d)
    print(c.mod())
    print(d.mod())


if __name__ == "__main__":
    main()
