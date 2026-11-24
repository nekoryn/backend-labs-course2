"""Вычисление угла между плоскостями ABC и BCD."""

from dataclasses import dataclass
import math


@dataclass(frozen=True)
class Point:
    """Точка (или вектор) в трёхмерном пространстве."""

    x: float
    y: float
    z: float

    def __sub__(self, other):
        return Point(
            self.x - other.x,
            self.y - other.y,
            self.z - other.z,
        )

    def dot(self, other):
        """Возвращает скалярное произведение векторов."""
        return self.x * other.x + self.y * other.y + self.z * other.z

    def cross(self, other):
        """Возвращает векторное произведение векторов."""
        return Point(
            self.y * other.z - self.z * other.y,
            self.z * other.x - self.x * other.z,
            self.x * other.y - self.y * other.x,
        )

    def absolute(self):
        """Возвращает длину вектора."""
        return math.sqrt(self.dot(self))

    def mod(self):
        """Синоним absolute, соответствующий обозначению модуля вектора."""
        return self.absolute()

    def __abs__(self):
        return self.absolute()


def plane_angle(a, b, c, d):
    """Возвращает угол между плоскостями ABC и BCD в градусах."""
    ab = b - a
    bc = c - b
    cd = d - c
    x = ab.cross(bc)
    y = bc.cross(cd)

    denominator = x.absolute() * y.absolute()
    if denominator == 0:
        raise ValueError("точки не должны порождать нулевые нормали плоскостей")

    cosine = x.dot(y) / denominator
    cosine = max(-1.0, min(1.0, cosine))
    return math.degrees(math.acos(cosine))


def main():
    coordinates = [tuple(map(float, input().split())) for _ in range(4)]
    angle = plane_angle(*(Point(*point) for point in coordinates))
    print(f"{angle:.2f}")


if __name__ == "__main__":
    main()
