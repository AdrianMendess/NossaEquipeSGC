<?php

declare(strict_types=1);

namespace Src\App\Services;

use Src\App\Dto\Cliente\CriarClienteDto;
use Src\App\Dto\Cliente\EditClienteDto;
use Src\App\Http\Exceptions\Cliente\ClienteException;
use Src\App\Infrastructure\IRepositories\IClienteRepository;
use Src\App\Models\Cliente;
use Src\App\Services\IServices\IClienteService;
use Src\Core\Transaction;

class ClienteService implements IClienteService
{
    public function __construct(
        private IClienteRepository $repository
    ) {
    }

    public function create(CriarClienteDto $dto): Cliente
    {
        $cpfCnpjLimpo  = $this->limparDigitos($dto->cpfCnpj);
        $telefoneLimpo = $this->limparDigitos($dto->telefone);

        $this->validarDocumento($cpfCnpjLimpo, $dto->tipo);

        if ($cpfCnpjLimpo !== null && $this->repository->existsByCpfCnpj($cpfCnpjLimpo)) {
            throw new ClienteException('Já existe um cliente cadastrado com este CPF/CNPJ.');
        }

        $agora = date('Y-m-d H:i:s');

        $novo = Cliente::fromArray([
            'nome'       => $dto->nome,
            'tipo'       => $dto->tipo,
            'cpf_cnpj'   => $cpfCnpjLimpo,
            'telefone'   => $telefoneLimpo,
            'status'     => true,
            'created_at' => $agora,
            'updated_at' => $agora,
        ]);

        return Transaction::run(fn () => $this->repository->create($novo));
    }

    public function update(EditClienteDto $dto): Cliente
    {
        $existente = $this->repository->getById($dto->id);

        if ($existente === null) {
            throw ClienteException::naoEncontrado();
        }

        $cpfCnpjLimpo  = $this->limparDigitos($dto->cpfCnpj);
        $telefoneLimpo = $this->limparDigitos($dto->telefone);

        $this->validarDocumento($cpfCnpjLimpo, $dto->tipo);

        if ($cpfCnpjLimpo !== null && $this->repository->existsByCpfCnpj($cpfCnpjLimpo, $dto->id)) {
            throw new ClienteException('Já existe outro cliente cadastrado com este CPF/CNPJ.');
        }

        $atualizado = Cliente::fromArray([
            'id'         => $dto->id,
            'nome'       => $dto->nome,
            'tipo'       => $dto->tipo,
            'cpf_cnpj'   => $cpfCnpjLimpo,
            'telefone'   => $telefoneLimpo,
            'status'     => $dto->status,
            'created_at' => $existente->getCreatedAt(),
            'updated_at' => date('Y-m-d H:i:s'),
            'version'    => $dto->version ?? $existente->getVersion(),
        ]);

        return Transaction::run(fn () => $this->repository->update($atualizado));
    }

    public function delete(string $id): bool
    {
        $existente = $this->repository->getById($id);

        if ($existente === null) {
            throw ClienteException::naoEncontrado();
        }

        return Transaction::run(fn () => $this->repository->delete($id));
    }

    public function getAll(?string $tipo = null, ?string $status = null, ?string $busca = null): array
{
    return $this->repository->getAll($tipo, $status, $busca);
}

    public function getById(string $id): Cliente
    {
        $cliente = $this->repository->getById($id);

        if ($cliente === null) {
            throw ClienteException::naoEncontrado();
        }

        return $cliente;
    }

    public function count(): int
    {
        return $this->repository->count();
    }

    private function limparDigitos(?string $valor): ?string
    {
        if ($valor === null) {
            return null;
        }

        $limpo = preg_replace('/\D/', '', $valor);

        return ($limpo !== null && $limpo !== '') ? $limpo : null;
    }

    private function validarDocumento(?string $cpfCnpj, ?string $tipo): void
    {
        if ($cpfCnpj === null) {
            return;
        }
        
        if ($tipo === 'pessoa_fisica' && strlen($cpfCnpj) !== 11) {
            throw new ClienteException('Para Pessoa Fisica, informe um CPF com 11 dígitos.');
        }

        if ($tipo === 'pessoa_juridica' && strlen($cpfCnpj) !== 14) {
            throw new ClienteException('Para Pessoa Juridica, informe um CNPJ com 14 dígitos.');
        }

        if (strlen($cpfCnpj) === 11 && !$this->isCpfValido($cpfCnpj)) {
            throw new ClienteException('O CPF informado é inválido.');
        }

        if (strlen($cpfCnpj) === 14 && !$this->isCnpjValido($cpfCnpj)) {
            throw new ClienteException('O CNPJ informado é inválido.');
        }
    }

    private function isCpfValido(string $cpf): bool
    {
        if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)=== 1) {
            return false;
        }

        for ($t = 9; $t < 11; $t++) {
            $soma = 0;
            for ($c = 0; $c < $t; $c++) {
                $soma += (int) $cpf[$c] * (($t + 1) - $c);
            }
            $digito = ((10 * $soma) % 11) % 10;
            if ((int) $cpf[$t] !== $digito) {
                return false;
            }
    }
    
    return true;
    }

    private function isCnpjValido(string $cnpj): bool
    {
        if (strlen($cnpj) !== 14 || preg_match('/^(\d)\1{13}$/', $cnpj) === 1) {
            return false;
    }

    $pesos1 = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        $pesos2 = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

        $soma1 = 0;
        for ($i = 0; $i < 12; $i++) {
            $soma1 += (int) $cnpj[$i] * $pesos1[$i];
        }
        $resto1  = $soma1 % 11;
        $digito1 = $resto1 < 2 ? 0 : 11 - $resto1;

        if ((int) $cnpj[12] !== $digito1) {
            return false;
        }

        $soma2 = 0;
        for ($i = 0; $i < 13; $i++) {
            $soma2 += (int) $cnpj[$i] * $pesos2[$i];
        }
        $resto2  = $soma2 % 11;
        $digito2 = $resto2 < 2 ? 0 : 11 - $resto2;

        return (int) $cnpj[13] === $digito2;
    }
}
