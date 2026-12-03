// Política de contraseñas de EcoRuta (debe coincidir con backend/account_service.php).
// 8–72 caracteres, al menos una mayúscula, una minúscula, un número y un símbolo.
export const PASSWORD_POLICY_HINT =
  'Entre 8 y 72 caracteres, con mayúscula, minúscula, número y símbolo (ej: EcoRuta#2026).';

export function passwordPolicyError(password) {
  if (typeof password !== 'string' || password.length === 0) {
    return 'Ingresá una contraseña.';
  }
  if (password.length < 8 || password.length > 72) {
    return 'La contraseña debe tener entre 8 y 72 caracteres.';
  }
  if (!/[A-Z]/.test(password)) {
    return 'La contraseña debe incluir al menos una letra mayúscula.';
  }
  if (!/[a-z]/.test(password)) {
    return 'La contraseña debe incluir al menos una letra minúscula.';
  }
  if (!/\d/.test(password)) {
    return 'La contraseña debe incluir al menos un número.';
  }
  if (!/[^A-Za-z0-9]/.test(password)) {
    return 'La contraseña debe incluir al menos un símbolo (ej: #, $, !, ?).';
  }
  return '';
}
