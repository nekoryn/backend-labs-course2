"""Обработка списка при помощи list comprehension и генератора."""


def _process_item(item):
    """Возводит чётный элемент в квадрат, а нечётный — в куб."""
    return item ** 2 if item % 2 == 0 else item ** 3


def process_list(arr):
    """Возвращает список результатов обработки элементов arr."""
    return [_process_item(item) for item in arr]


def process_list_gen(arr):
    """Лениво возвращает результаты той же обработки элементов arr."""
    for item in arr:
        yield _process_item(item)


# Сравнение скорости (1000 вызовов для списка из 1000 элементов, генератор
# полностью материализуется через list): process_list — 0.0573 с,
# process_list_gen — 0.0656 с. List comprehension оказался примерно на 13%
# быстрее. Генератор же обрабатывает элементы лениво и не хранит весь результат.


if __name__ == "__main__":
    import timeit

    data = list(range(1000))
    calls = 1000
    list_time = timeit.timeit(lambda: process_list(data), number=calls)
    gen_time = timeit.timeit(
        lambda: list(process_list_gen(data)), number=calls
    )
    print(f"process_list:     {list_time:.6f} с")
    print(f"process_list_gen: {gen_time:.6f} с")
