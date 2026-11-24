"""Форматирование данных сотрудника."""


def show_employee(name, salary=100000):
    """Возвращает строку с именем сотрудника и его зарплатой."""
    return f"{name}: {salary} ₽"


if __name__ == "__main__":
    print(show_employee("Иванов Иван Иванович", 30000))
