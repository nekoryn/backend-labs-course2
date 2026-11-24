"""Тесты для всех задач домашней работы."""

from datetime import datetime
import inspect
import math
import random

import pytest

import average_scores
import circle_square_mk as monte_carlo
import complex_numbers
import fibonacci as fibonacci_module
import file_search as file_search_module
import files_sort as files_sort_module
import log_decorator as log_decorator_module
import my_sum_argv
import people_sort as people_sort_module
import phone_number as phone_number_module
import plane_angle as plane_angle_module
from average_scores import compute_average_scores
from circle_square_mk import circle_square_mk
from complex_numbers import Complex
from email_validation import filter_emails, filter_mail, fun
from fact import fact_it, fact_rec
from fibonacci import cube, fibonacci
from file_search import find_file, read_first_lines
from files_sort import sort_files
from log_decorator import function_logger
from my_sum import my_sum
from people_sort import name_format
from phone_number import (
    format_phone_number,
    normalize_phone_number,
    sort_phone,
    sort_phone_numbers,
)
from plane_angle import Point, plane_angle
from process_list import process_list, process_list_gen
from show_employee import show_employee
from sum_and_sub import sum_and_sub


# 1. Факториал
@pytest.mark.parametrize("function", [fact_rec, fact_it])
@pytest.mark.parametrize(
    ("n", "expected"),
    [(0, 1), (1, 1), (2, 2), (3, 6), (5, 120), (10, 3_628_800)],
)
def test_factorial(function, n, expected):
    assert function(n) == expected


@pytest.mark.parametrize("function", [fact_rec, fact_it])
def test_factorial_rejects_negative_numbers(function):
    with pytest.raises(ValueError):
        function(-1)


@pytest.mark.parametrize("function", [fact_rec, fact_it])
def test_factorial_rejects_non_integer_numbers(function):
    with pytest.raises(TypeError):
        function(2.5)


# 2. Данные сотрудника
@pytest.mark.parametrize(
    ("args", "expected"),
    [
        (("Иванов Иван Иванович", 30000), "Иванов Иван Иванович: 30000 ₽"),
        (("Петров Пётр",), "Петров Пётр: 100000 ₽"),
        (("Сидорова Анна", 0), "Сидорова Анна: 0 ₽"),
        (("Иванов Иван", 125000.5), "Иванов Иван: 125000.5 ₽"),
    ],
)
def test_show_employee(args, expected):
    assert show_employee(*args) == expected


# 3. Сумма и разность
@pytest.mark.parametrize(
    ("a", "b", "expected"),
    [
        (2, 3, (5, -1)),
        (5, 5, (10, 0)),
        (-2, 3, (1, -5)),
        (2.5, 1.25, (3.75, 1.25)),
        (0, -4, (-4, 4)),
        (-1.5, -2.5, (-4.0, 1.0)),
    ],
)
def test_sum_and_sub(a, b, expected):
    assert sum_and_sub(a, b) == pytest.approx(expected)


# 4. Обработка списка
@pytest.mark.parametrize(
    ("source", "expected"),
    [
        ([], []),
        ([1, 2, 3, 4], [1, 4, 27, 16]),
        ([-2, -1, 0], [4, -1, 0]),
        ([5], [125]),
        ([10, 11, 12], [100, 1331, 144]),
    ],
)
def test_process_list_and_generator(source, expected):
    assert process_list(source) == expected
    assert list(process_list_gen(source)) == expected


def test_process_list_gen_is_lazy():
    generator = process_list_gen(iter([1, 2, 3]))
    assert inspect.isgenerator(generator)
    assert next(generator) == 1
    assert list(generator) == [4, 27]


# 5. Сумма произвольного количества аргументов
@pytest.mark.parametrize(
    ("arguments", "expected"),
    [
        ((), 0),
        ((7,), 7),
        ((1, 2, 3, 4, 5), 15),
        ((-1, -2, 3), 0),
        ((1.5, 2.25, 0.25), 4.0),
        ((1, 2.5, -3), 0.5),
    ],
)
def test_my_sum(arguments, expected):
    assert my_sum(*arguments) == pytest.approx(expected)


# 6. Аргументы командной строки
@pytest.mark.parametrize(
    ("arguments", "expected_output"),
    [
        (["1", "2", "3", "4", "5"], "15\n"),
        (["1.5", "2.25", "0.25"], "4.0\n"),
        (["-2", "5", "-3"], "0\n"),
        ([], "0\n"),
    ],
)
def test_my_sum_argv_main(arguments, expected_output, capsys):
    my_sum_argv.main(arguments)
    assert capsys.readouterr().out == expected_output


@pytest.mark.parametrize(
    ("value", "expected"),
    [("12", 12), ("-3", -3), ("2.5", 2.5), ("1e2", 100.0)],
)
def test_parse_number(value, expected):
    result = my_sum_argv.parse_number(value)
    assert result == expected
    assert type(result) is type(expected)


# 7. Сортировка файлов
@pytest.mark.parametrize(
    ("filenames", "expected"),
    [
        (
            ["a.py", "a.txt", "b.py", "b.txt", "c.py", "c.txt"],
            ["a.py", "b.py", "c.py", "a.txt", "b.txt", "c.txt"],
        ),
        (
            ["z.txt", "a", "b.py", ".env", "x.tar.gz"],
            [".env", "a", "x.tar.gz", "b.py", "z.txt"],
        ),
        ([], []),
    ],
)
def test_sort_files(tmp_path, filenames, expected):
    for filename in filenames:
        (tmp_path / filename).write_text("data", encoding="utf-8")
    assert sort_files(tmp_path) == expected


def test_sort_files_ignores_directories(tmp_path):
    (tmp_path / "a.txt").mkdir()
    (tmp_path / "nested").mkdir()
    (tmp_path / "b.txt").write_text("file", encoding="utf-8")
    (tmp_path / "a.py").write_text("file", encoding="utf-8")
    assert sort_files(tmp_path) == ["a.py", "b.txt"]


def test_files_sort_main(tmp_path, capsys):
    (tmp_path / "b.txt").write_text("", encoding="utf-8")
    (tmp_path / "a.py").write_text("", encoding="utf-8")
    (tmp_path / "a.txt").write_text("", encoding="utf-8")
    files_sort_module.main([str(tmp_path)])
    assert capsys.readouterr().out == "a.py\na.txt\nb.txt\n"


# 8. Рекурсивный поиск файла
def test_find_file_in_nested_directory(tmp_path):
    nested = tmp_path / "one" / "two"
    nested.mkdir(parents=True)
    target = nested / "target.txt"
    target.write_text("content", encoding="utf-8")
    assert find_file("target.txt", tmp_path) == str(target)


def test_find_file_prefers_root_file(tmp_path):
    root_target = tmp_path / "target.txt"
    root_target.write_text("root", encoding="utf-8")
    nested = tmp_path / "nested"
    nested.mkdir()
    (nested / "target.txt").write_text("nested", encoding="utf-8")
    assert find_file("target.txt", tmp_path) == str(root_target)


def test_find_file_returns_none(tmp_path):
    assert find_file("missing.txt", tmp_path) is None


def test_read_first_lines_returns_at_most_five(tmp_path):
    source = tmp_path / "data.txt"
    source.write_text("1\n2\n3\n4\n5\n6\n", encoding="utf-8")
    assert read_first_lines(source) == ["1", "2", "3", "4", "5"]


def test_read_first_lines_handles_short_file(tmp_path):
    source = tmp_path / "data.txt"
    source.write_text("first\nsecond", encoding="utf-8")
    assert read_first_lines(source) == ["first", "second"]


def test_file_search_main_when_file_is_missing(tmp_path, monkeypatch, capsys):
    monkeypatch.setattr(file_search_module, "__file__", str(tmp_path / "search.py"))
    file_search_module.main(["missing.txt"])
    assert capsys.readouterr().out == "Файл missing.txt не найден\n"


def test_file_search_main_prints_five_lines(tmp_path, monkeypatch, capsys):
    (tmp_path / "data.txt").write_text(
        "1\n2\n3\n4\n5\n6\n", encoding="utf-8"
    )
    monkeypatch.setattr(file_search_module, "__file__", str(tmp_path / "search.py"))
    file_search_module.main(["data.txt"])
    assert capsys.readouterr().out == "1\n2\n3\n4\n5\n"


# 9. Валидация электронной почты
@pytest.mark.parametrize(
    "email",
    [
        "lara@mospolytech.ru",
        "brian-23@mospolytech.ru",
        "britts_54@mospolytech.ru",
        "USER_123@site123.com",
        "a@b.c",
        "a-b_c@123.xyz",
        "User@Site.RU",
        "0@0.a",
    ],
)
def test_valid_emails(email):
    assert fun(email) is True


@pytest.mark.parametrize(
    "email",
    [
        "",
        "plainaddress",
        "user name@site.ru",
        "user@site-name.ru",
        "user@site_name.ru",
        "user@site.r1",
        "user@site.long",
        "user@site.",
        "user@@site.ru",
        "@site.ru",
        "user@.ru",
        "юзер@site.ru",
        "user@site.ru\n",
    ],
)
def test_invalid_emails(email):
    assert fun(email) is False


def test_filter_emails_sorts_and_filters():
    emails = [
        "lara@mospolytech.ru",
        "invalid@site-name.ru",
        "brian-23@mospolytech.ru",
        "britts_54@mospolytech.ru",
    ]
    assert filter_emails(emails) == [
        "brian-23@mospolytech.ru",
        "britts_54@mospolytech.ru",
        "lara@mospolytech.ru",
    ]


def test_filter_emails_with_no_valid_addresses():
    assert filter_emails(["bad", "also@bad-address.ru"]) == []


def test_filter_mail_preserves_input_order():
    emails = ["z@site.ru", "invalid", "a@site.ru"]
    assert filter_mail(emails) == ["z@site.ru", "a@site.ru"]


# 10. Числа Фибоначчи
@pytest.mark.parametrize(
    ("n", "expected"),
    [
        (0, []),
        (1, [0]),
        (2, [0, 1]),
        (5, [0, 1, 1, 2, 3]),
        (8, [0, 1, 1, 2, 3, 5, 8, 13]),
        (15, [0, 1, 1, 2, 3, 5, 8, 13, 21, 34, 55, 89, 144, 233, 377]),
    ],
)
def test_fibonacci(n, expected):
    assert fibonacci(n) == expected


@pytest.mark.parametrize(
    ("number", "expected"), [(-2, -8), (0, 0), (1, 1), (3, 27)]
)
def test_cube(number, expected):
    assert cube(number) == expected


def test_fibonacci_main(monkeypatch, capsys):
    monkeypatch.setattr("builtins.input", lambda: "5")
    fibonacci_module.main()
    assert capsys.readouterr().out == "[0, 1, 1, 8, 27]\n"


# 11. Средние оценки
@pytest.mark.parametrize(
    ("scores", "expected"),
    [
        (
            [
                (89, 90, 78, 93, 80),
                (90, 91, 85, 88, 86),
                (91, 92, 83, 89, 90.5),
            ],
            (90.0, 91.0, 82.0, 90.0, 85.5),
        ),
        ([(50,), (100,), (75,)], (75.0,)),
        ([(0, 50, 100)], (0.0, 50.0, 100.0)),
        ([(1, 2), (2, 4)], (1.5, 3.0)),
        ([(100, 0), (0, 100), (50, 50)], (50.0, 50.0)),
    ],
)
def test_compute_average_scores(scores, expected):
    result = compute_average_scores(scores)
    assert isinstance(result, tuple)
    assert result == pytest.approx(expected)


def test_compute_average_scores_empty_input():
    assert compute_average_scores([]) == tuple()


def test_average_scores_main(monkeypatch, capsys):
    lines = iter(
        [
            "5 3",
            "89 90 78 93 80",
            "90 91 85 88 86",
            "91 92 83 89 90.5",
        ]
    )
    monkeypatch.setattr("builtins.input", lambda: next(lines))
    average_scores.main()
    assert capsys.readouterr().out == "90.0\n91.0\n82.0\n90.0\n85.5\n"


# 12. Угол между плоскостями
@pytest.mark.parametrize(
    ("points", "expected"),
    [
        (
            [(0, 0, 0), (1, 0, 0), (1, 1, 0), (0, 1, 0)],
            0.0,
        ),
        (
            [(0, 0, 0), (1, 0, 0), (1, 1, 0), (0, 1, 1)],
            45.0,
        ),
        (
            [(0, 0, 0), (1, 0, 0), (1, 1, 0), (1, 0, 1)],
            90.0,
        ),
        (
            [(0, 0, 0), (1, 0, 0), (1, 1, 0), (2, 1, 1)],
            135.0,
        ),
    ],
)
def test_plane_angle(points, expected):
    angle = plane_angle(*(Point(*point) for point in points))
    assert angle == pytest.approx(expected, abs=0.01)


def test_point_vector_operations():
    a = Point(1, 2, 3)
    b = Point(4, 5, 6)
    assert b - a == Point(3, 3, 3)
    assert a.dot(b) == 32
    assert a.cross(b) == Point(-3, 6, -3)
    assert a.absolute() == pytest.approx(math.sqrt(14))
    assert a.mod() == pytest.approx(math.sqrt(14))
    assert abs(a) == pytest.approx(math.sqrt(14))


def test_plane_angle_rejects_degenerate_planes():
    points = [Point(0, 0, 0), Point(1, 0, 0), Point(2, 0, 0), Point(3, 0, 0)]
    with pytest.raises(ValueError):
        plane_angle(*points)


def test_plane_angle_main_prints_two_decimal_places(monkeypatch, capsys):
    lines = iter(["0 0 0", "1 0 0", "1 1 0", "1 0 1"])
    monkeypatch.setattr("builtins.input", lambda: next(lines))
    plane_angle_module.main()
    assert capsys.readouterr().out == "90.00\n"


# 13. Форматирование телефонных номеров
@pytest.mark.parametrize(
    ("phone", "expected"),
    [
        ("07895462130", "+7 (789) 546-21-30"),
        ("89875641230", "+7 (987) 564-12-30"),
        ("9195969878", "+7 (919) 596-98-78"),
        ("+79195969878", "+7 (919) 596-98-78"),
        ("09195969878", "+7 (919) 596-98-78"),
    ],
)
def test_format_phone_number(phone, expected):
    assert format_phone_number(phone) == expected


def test_sort_phone_numbers_example():
    phones = ["07895462130", "89875641230", "9195969878"]
    assert sort_phone_numbers(phones) == [
        "+7 (789) 546-21-30",
        "+7 (919) 596-98-78",
        "+7 (987) 564-12-30",
    ]


def test_sort_phone_numbers_does_not_mutate_input():
    phones = ["89876543210", "9123456789"]
    original = phones.copy()
    assert sort_phone_numbers(phones) == [
        "+7 (912) 345-67-89",
        "+7 (987) 654-32-10",
    ]
    assert phones == original


@pytest.mark.parametrize(
    "phone", ["123", "12345678901", "+7abcdefghij", "+81234567890"]
)
def test_phone_number_rejects_invalid_input(phone):
    with pytest.raises(ValueError):
        normalize_phone_number(phone)


def test_sort_phone_decorator_returns_sorted_numbers(capsys):
    assert sort_phone(["07895462130", "89875641230", "9195969878"]) == [
        "+7 (789) 546-21-30",
        "+7 (919) 596-98-78",
        "+7 (987) 564-12-30",
    ]
    assert capsys.readouterr().out == ""


def test_phone_number_main(monkeypatch, capsys):
    lines = iter(["3", "07895462130", "89875641230", "9195969878"])
    monkeypatch.setattr("builtins.input", lambda: next(lines))
    phone_number_module.main()
    assert capsys.readouterr().out == (
        "+7 (789) 546-21-30\n"
        "+7 (919) 596-98-78\n"
        "+7 (987) 564-12-30\n"
    )


# 14. Сортировка списка людей
@pytest.mark.parametrize(
    ("people", "expected"),
    [
        (
            [
                ["Mike", "Thomson", "20", "M"],
                ["Robert", "Bustle", "32", "M"],
                ["Andria", "Bustle", "30", "F"],
            ],
            ["Mr. Mike Thomson", "Ms. Andria Bustle", "Mr. Robert Bustle"],
        ),
        (
            [
                ["First", "Person", "20", "M"],
                ["Second", "Person", "20", "F"],
                ["Third", "Person", "10", "M"],
            ],
            ["Mr. Third Person", "Mr. First Person", "Ms. Second Person"],
        ),
        (
            [
                ["Henry", "Davids", "9", "M"],
                ["Mary", "George", "10", "F"],
            ],
            ["Mr. Henry Davids", "Ms. Mary George"],
        ),
        ([], []),
    ],
)
def test_name_format_and_age_sorting(people, expected):
    assert name_format(people) == expected


def test_people_sort_does_not_mutate_input():
    people = [["B", "Two", "30", "M"], ["A", "One", "20", "F"]]
    original = [person.copy() for person in people]
    assert name_format(people) == ["Ms. A One", "Mr. B Two"]
    assert people == original


def test_people_sort_main(monkeypatch, capsys):
    lines = iter(
        [
            "3",
            "Mike Thomson 20 M",
            "Robert Bustle 32 M",
            "Andria Bustle 30 F",
        ]
    )
    monkeypatch.setattr("builtins.input", lambda: next(lines))
    people_sort_module.main()
    assert capsys.readouterr().out == (
        "Mr. Mike Thomson\n"
        "Ms. Andria Bustle\n"
        "Mr. Robert Bustle\n"
    )


# 15. Комплексные числа
@pytest.mark.parametrize(
    ("operation", "expected"),
    [
        (lambda c, d: c + d, "7.00+7.00i"),
        (lambda c, d: c - d, "-3.00-5.00i"),
        (lambda c, d: c * d, "4.00+17.00i"),
        (lambda c, d: c / d, "0.26-0.11i"),
        (lambda c, d: c.mod(), "2.24+0.00i"),
        (lambda c, d: d.mod(), "7.81+0.00i"),
    ],
)
def test_complex_operations_example(operation, expected):
    c = Complex(2, 1)
    d = Complex(5, 6)
    assert str(operation(c, d)) == expected


@pytest.mark.parametrize(
    ("number", "expected"),
    [
        (Complex(3, 0), "3.00+0.00i"),
        (Complex(0, 2), "0.00+2.00i"),
        (Complex(0, -2), "0.00-2.00i"),
        (Complex(-0.0001, 0.0001), "0.00+0.00i"),
        (Complex(-2, -3), "-2.00-3.00i"),
    ],
)
def test_complex_formatting(number, expected):
    assert str(number) == expected


def test_complex_arithmetic_attributes():
    c = Complex(-1.5, 2)
    d = Complex(0.5, -4)
    addition = c + d
    subtraction = c - d
    multiplication = c * d
    assert (addition.real, addition.imaginary) == (-1.0, -2.0)
    assert (subtraction.real, subtraction.imaginary) == (-2.0, 6.0)
    assert (multiplication.real, multiplication.imaginary) == (7.25, 7.0)


def test_complex_absolute_value():
    number = Complex(3, 4)
    assert abs(number) == 5
    assert number.mod().real == 5
    assert number.mod().imaginary == 0


def test_complex_division_by_zero():
    with pytest.raises(ZeroDivisionError):
        Complex(1, 2) / Complex(0, 0)


def test_complex_main_example(monkeypatch, capsys):
    lines = iter(["2 1", "5 6"])
    monkeypatch.setattr("builtins.input", lambda: next(lines))
    complex_numbers.main()
    assert capsys.readouterr().out == (
        "7.00+7.00i\n"
        "-3.00-5.00i\n"
        "4.00+17.00i\n"
        "0.26-0.11i\n"
        "2.24+0.00i\n"
        "7.81+0.00i\n"
    )


# 16. Метод Монте-Карло
@pytest.mark.parametrize(("radius", "experiments"), [(-1, 100), (1, 0), (1, -5)])
def test_circle_square_mk_rejects_invalid_values(radius, experiments):
    with pytest.raises(ValueError):
        circle_square_mk(radius, experiments)


def test_circle_square_mk_rejects_non_integer_experiment_count():
    with pytest.raises(TypeError):
        circle_square_mk(1, 10.5)


def test_circle_square_mk_zero_radius():
    assert circle_square_mk(0, 100) == 0


def test_circle_square_mk_with_controlled_points(monkeypatch):
    coordinates = iter([0, 0, 1, 1, 0, 1, 1, 0])
    monkeypatch.setattr(
        monte_carlo.random, "uniform", lambda start, end: next(coordinates)
    )
    assert circle_square_mk(1, 4) == 3.0


def test_circle_square_mk_all_points_inside(monkeypatch):
    monkeypatch.setattr(monte_carlo.random, "uniform", lambda start, end: 0)
    assert circle_square_mk(2, 10) == 16


@pytest.mark.parametrize("radius", [1.0, 2.5])
def test_circle_square_mk_approximates_formula(radius):
    random.seed(12345)
    estimate = circle_square_mk(radius, 50_000)
    exact = math.pi * radius ** 2
    assert estimate == pytest.approx(exact, rel=0.05)


# 17. Декоратор для логирования
def test_function_logger_writes_all_information(tmp_path, monkeypatch):
    log_path = tmp_path / "calls.log"
    moments = iter(
        [
            datetime(2024, 2, 19, 16, 0, 12, 670738),
            datetime(2024, 2, 19, 16, 0, 14, 170738),
        ]
    )

    class FakeDateTime:
        @classmethod
        def now(cls):
            return next(moments)

    monkeypatch.setattr(log_decorator_module, "datetime", FakeDateTime)

    @function_logger(log_path)
    def combine(a, b, scale=1):
        return (a + b) * scale

    assert combine(2, 3, scale=2) == 10
    assert combine.__name__ == "combine"
    assert log_path.read_text(encoding="utf-8").splitlines() == [
        "combine",
        "2024-02-19 16:00:12.670738",
        "(2, 3)",
        "{'scale': 2}",
        "10",
        "2024-02-19 16:00:14.170738",
        "0:00:01.500000",
    ]


def test_function_logger_logs_dash_for_none_and_omits_empty_args(tmp_path):
    log_path = tmp_path / "calls.log"

    @function_logger(log_path)
    def do_nothing():
        return None

    assert do_nothing() is None
    lines = log_path.read_text(encoding="utf-8").splitlines()
    assert len(lines) == 5
    assert lines[0] == "do_nothing"
    assert lines[2] == "-"
    datetime.fromisoformat(lines[1])
    datetime.fromisoformat(lines[3])


def test_function_logger_appends_to_existing_file(tmp_path):
    log_path = tmp_path / "calls.log"

    @function_logger(log_path)
    def identity(value):
        return value

    identity(1)
    identity(2)
    lines = log_path.read_text(encoding="utf-8").splitlines()
    assert len(lines) == 12
    assert lines.count("identity") == 2
    assert "(1,)" in lines
    assert "(2,)" in lines


def test_function_logger_logs_keyword_arguments(tmp_path):
    log_path = tmp_path / "calls.log"

    @function_logger(str(log_path))
    def make_dict(**kwargs):
        return kwargs

    assert make_dict(first=1, second=2) == {"first": 1, "second": 2}
    lines = log_path.read_text(encoding="utf-8").splitlines()
    assert "{'first': 1, 'second': 2}" in lines
    assert not any(line.startswith("(") for line in lines)
