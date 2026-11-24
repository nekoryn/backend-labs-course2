"""Вычисление площади круга методом Монте-Карло."""

import math
import random


def circle_square_mk(r, n):
    """Оценивает площадь круга радиуса r по n случайным экспериментам."""
    if r < 0:
        raise ValueError("радиус не может быть отрицательным")
    if not isinstance(n, int):
        raise TypeError("количество экспериментов должно быть целым")
    if n <= 0:
        raise ValueError("количество экспериментов должно быть положительным")

    radius_squared = r ** 2
    inside = 0
    for _ in range(n):
        x = random.uniform(-r, r)
        y = random.uniform(-r, r)
        if x * x + y * y <= radius_squared:
            inside += 1

    square_area = 4 * radius_squared
    return square_area * inside / n


# Погрешность метода случайна, её среднеквадратичная оценка пропорциональна
# 1 / sqrt(n): относительная ошибка обычно составляет около 5% при n=100,
# 0.5% при n=10_000 и 0.05% при n=1_000_000. При r=1 и seed=42 получены
# погрешности 1.859%, 0.178% и 0.045% соответственно. Это не гарантированная
# граница для одного запуска; ошибка отдельных экспериментов может колебаться.


if __name__ == "__main__":
    random.seed(42)
    radius = 1.0
    exact = math.pi * radius ** 2
    for experiments in (100, 10_000, 1_000_000):
        estimate = circle_square_mk(radius, experiments)
        relative_error = abs(estimate - exact) / exact * 100
        print(
            f"n={experiments}: площадь={estimate:.6f}, "
            f"относительная погрешность={relative_error:.3f}%"
        )
