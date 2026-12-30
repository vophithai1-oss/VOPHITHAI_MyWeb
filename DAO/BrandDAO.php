
<?php

require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Brand.php";

class BrandDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    // Lay tat ca thuong hieu
    public function getAll(): array
    {
        $sql = "SELECT * FROM brands ORDER BY id DESC";

        $stmt = $this->conn->query($sql);

        $brands = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

            $brand = new Brand($row["name"]);

            $brand->id = (int)$row["id"];
            $brand->slug = $row["slug"];
            $brand->description = $row["description"];
            $brand->image = $row["image"];
            $brand->status = (int)$row["status"];
            $brand->createdAt = $row["created_at"];
            $brand->updatedAt = $row["updated_at"];

            $brands[] = $brand;
        }

        return $brands;
    }

    // Lay thuong hieu theo ID
    public function getById(int $id): ?Brand
    {
        $sql = "SELECT * FROM brands WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            "id" => $id
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $brand = new Brand($row["name"]);

        $brand->id = (int)$row["id"];
        $brand->slug = $row["slug"];
        $brand->description = $row["description"];
        $brand->image = $row["image"];
        $brand->status = (int)$row["status"];
        $brand->createdAt = $row["created_at"];
        $brand->updatedAt = $row["updated_at"];

        return $brand;
    }

    // Them thuong hieu
    public function insert(Brand $brand): bool
    {
        $sql = "INSERT INTO brands
                (name, slug, description, status)
                VALUES
                (:name, :slug, :description, :status)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "name" => $brand->name,
            "slug" => $brand->slug,
            "description" => $brand->description,
            "status" => $brand->status
        ]);
    }

    // Cap nhat thuong hieu
    public function update(Brand $brand): bool
    {
        $sql = "UPDATE brands
                SET name = :name,
                    slug = :slug,
                    description = :description,
                    status = :status
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "id" => $brand->id,
            "name" => $brand->name,
            "slug" => $brand->slug,
            "description" => $brand->description,
            "status" => $brand->status
        ]);
    }

    // Xoa thuong hieu
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM brands WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            "id" => $id
        ]);

        return $stmt->rowCount() > 0;
    }
}
