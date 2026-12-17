<?php

declare(strict_types=1);

namespace Src\App\Infrastructure\Repositories;

use PDO;
use Src\App\Http\Exceptions\Cliente\ClienteException;
use Src\App\Infrastructure\IRepositories\IClienteRepository;
use Src\App\Models\Cliente;
use Src\Core\Database;

// TODO: renomeie para o seu domínio e adapte os campos SQL
class ClienteRepository implements IClienteRepository
{
    private PDO $conn;

    public function __construct(Database $conn)
    {
        $this->conn = $conn->getConnection();
    }

    public function create(Cliente $cliente): Cliente
    {
        $sql = 'INSERT INTO tb_cliente (id, nome, tipo, cpf_cnpj, telefone, status, created_at, updated_at)
                VALUES (:id, :nome, :tipo, :cpf_cnpj, :telefone, :status, :created_at, :updated_at)';
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id',         $cliente->getId(), PDO::PARAM_STR);
        $stmt->bindValue(':nome',       $cliente->getNome());
        $stmt->bindValue(':tipo',       $cliente->getTipo());
        $stmt->bindValue(':cpf_cnpj',   $cliente->getCpfCnpj());
        $stmt->bindValue(':telefone',   $cliente->getTelefone());
        $stmt->bindValue(':status',     $cliente->getStatus(),PDO::PARAM_BOOL);
        $stmt->bindValue(':created_at', $cliente->getCreatedAt());
        $stmt->bindValue(':updated_at', $cliente->getUpdatedAt());
        $stmt->execute();

        return $cliente;
    }

    public function update(Cliente $cliente): Cliente
    {
        $sql = 'UPDATE tb_cliente
                SET nome = :nome, tipo = :tipo, cpf_cnpj = :cpf_cnpj, telefone = :telefone, 
                    status = :status, updated_at = :updated_at, version = version + 1
                WHERE id = :id AND version = :expectedVersion';
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':nome',     $cliente->getNome());
        $stmt->bindValue(':tipo',     $cliente->getTipo());
        $stmt->bindValue(':cpf_cnpj', $cliente->getCpfCnpj());
        $stmt->bindValue(':telefone', $cliente->getTelefone());
        $stmt->bindValue(':status',   $cliente->getStatus(), PDO::PARAM_BOOL);
        $stmt->bindValue(':updated_at', $cliente->getUpdatedAt());
        $stmt->bindValue(':id',       $cliente->getId(), PDO::PARAM_STR);
        $stmt->bindValue(':expectedVersion', $cliente->getVersion(), PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            throw ClienteException::conflitoDeEdicao();
        }

        return $cliente;
    }

    public function getAll(?string $tipo = null, ?string $status = null, ?string $busca = null): array
{
    $select = 'SELECT id, nome, tipo, cpf_cnpj, telefone, status, version';    $conditions = [];
    $params = [];
    $orderBy = ' ORDER BY id DESC';

    if ($tipo === 'pessoa_fisica' || $tipo === 'pessoa_juridica') {
        $conditions[] = 'tipo = :tipo';
        $params[':tipo'] = $tipo;
    }

    if ($status === '0' || $status === '1'){
    $conditions[] = 'status = :status';
    $params[':status'] = (int) $status;
    }

    $busca = trim((string) $busca);
    if($busca !== '') {
        $apenasDigitos = preg_replace('/\D/', '', $busca);
        $apenasSimbolosDoc = preg_replace('/[\.\-\/\s]/', '', $busca);
        $termoFullText = $this->prepararTermoFullText($busca);

        if($apenasDigitos !== null && $apenasDigitos !== '' && $apenasDigitos === $apenasSimbolosDoc) {
            $conditions[] = 'cpf_cnpj LIKE :busca_doc';
            $params[':busca_doc'] = '%' . $apenasDigitos . '%';
        } elseif ($termoFullText !== '') {
                $select .= ', MATCH(nome, cpf_cnpj) AGAINST(:busca_ft IN BOOLEAN MODE) AS relevancia';
                $conditions[] = 'MATCH(nome, cpf_cnpj) AGAINST(:busca_ft_where IN BOOLEAN MODE)';
                $params[':busca_ft'] = $termoFullText;
                $params[':busca_ft_where'] = $termoFullText;
                $orderBy = ' ORDER BY relevancia DESC, id DESC';
        } else {
            $conditions[] = 'nome LIKE :busca_nome';
            $params['busca_nome'] = '%' . $busca . '%';
        }
    }

    $sql = $select . ' FROM tb_cliente';

    if (!empty($conditions)) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $sql .= $orderBy;

    $stmt = $this->conn->prepare($sql);
    $stmt->execute($params);
    $itens = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $itens[] = new Cliente(
            nome: $row['nome'],
            tipo: $row['tipo'],
            cpfCnpj: $row['cpf_cnpj'] ?? null,
            telefone: $row['telefone'] ?? null,
            status: (bool) $row['status'],
            created_at: null,
            updated_at: null,
            id: $row['id'],
            version: (int) $row['version'],
        );
    }

    return $itens;
}

    private function prepararTermoFullText(string $busca): string
    {
        $limpo = preg_replace('/[+\-@<>()~*"]+/', ' ', $busca);
        $palavras = preg_split('/\s+/', trim((string) $limpo)) ?: [];

        $termos = [];
        foreach ($palavras as $palavra) {
            if (mb_strlen($palavra) >= 3) {
                $termos[] = '+' . $palavra . '*';
            }
        }

        return implode(' ', $termos);
    }

      public function getById(string $id): ?Cliente
    {
        $sql = 'SELECT * FROM tb_cliente WHERE id = :id';
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Cliente(
                nome: $row['nome'],
                tipo: $row['tipo'],
                cpfCnpj: $row['cpf_cnpj'],
                telefone: $row['telefone'],
                status: (bool) $row['status'],
                created_at: $row['created_at'],
                updated_at: $row['updated_at'],
                id: $row['id'],
                version: (int) $row['version'],
            );
        }

        return null;
    }

    public function delete(string $id): bool
    {
        $sql = 'DELETE FROM tb_cliente WHERE id = :id';
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function count(): int
    {
        $stmt = $this->conn->query('SELECT COUNT(*) FROM tb_cliente');
        return (int) $stmt->fetchColumn();
    }

    public function existsByCpfCnpj(string $cpfCnpj, ?string $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM tb_cliente WHERE cpf_cnpj = :cpf_cnpj';

        if ($ignoreId !== null) {
            $sql .= ' AND id != :ignore_id';
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':cpf_cnpj', $cpfCnpj, PDO::PARAM_STR);

        if ($ignoreId !== null) {
            $stmt->bindValue(':ignore_id', $ignoreId, PDO::PARAM_STR);
        }

        $stmt->execute();

        return (int) $stmt->fetchColumn() > 0;
    }
}
