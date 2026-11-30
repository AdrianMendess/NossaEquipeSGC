import { applyMask, validateCpfCnpj, validateTelefone } from '../utils/util.js';

const cpfCnpjInput  = document.getElementById('cpf_cnpj');
const telefoneInput = document.getElementById('telefone');

applyMask(cpfCnpjInput, 'cpf_cnpj');
applyMask(telefoneInput, 'telefone');

cpfCnpjInput?.addEventListener('blur', () => validateCpfCnpj(cpfCnpjInput));
telefoneInput?.addEventListener('blur', () => validateTelefone(telefoneInput));