"""Вычисление средних баллов студентов."""


def compute_average_scores(scores):
    """Возвращает кортеж средних баллов для каждого студента.

    Каждый внутренний кортеж scores содержит оценки всех студентов
    по одному предмету.
    """
    if not scores:
        return tuple()
    return tuple(
        sum(student_scores) / len(scores)
        for student_scores in zip(*scores)
    )


def main():
    students_count, subjects_count = map(int, input().split())
    scores = []
    for _ in range(subjects_count):
        subject_scores = tuple(map(float, input().split()))
        scores.append(subject_scores[:students_count])

    for average in compute_average_scores(scores):
        print(f"{average:.1f}")


if __name__ == "__main__":
    main()
