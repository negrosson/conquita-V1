<?php
/**
 * Servicio de autenticación por código OTP de 6 dígitos para Pasaporte del Corredor
 */

declare(strict_types=1);

class OtpAuthService
{
    public function __construct(private PDO $db) {}

    public function generateOtp(string $email): array
    {
        $email = strtolower(trim($email));
        $stmt = $this->db->prepare('SELECT id, nombre_completo, email FROM corredores WHERE LOWER(email) = ? LIMIT 1');
        $stmt->execute([$email]);
        $corredor = $stmt->fetch();

        if (!$corredor) {
            return ['ok' => false, 'error' => 'No encontramos un corredor registrado con ese correo electrónico.'];
        }

        // Invalidar códigos previos no usados
        $this->db->prepare('UPDATE codigos_otp SET usado = 1 WHERE email = ? AND usado = 0')->execute([$email]);

        $codigo = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expira = (new DateTimeImmutable('+15 minutes'))->format('Y-m-d H:i:s');

        $ins = $this->db->prepare('INSERT INTO codigos_otp (email, codigo, expira_en) VALUES (?, ?, ?)');
        $ins->execute([$email, $codigo, $expira]);

        return [
            'ok'       => true,
            'email'    => $corredor['email'],
            'nombre'   => $corredor['nombre_completo'],
            'codigo'   => $codigo,
            'expira'   => $expira,
        ];
    }

    public function verifyOtp(string $email, string $codigo): array
    {
        $email = strtolower(trim($email));
        $codigo = trim($codigo);

        $stmt = $this->db->prepare(
            'SELECT id, expira_en FROM codigos_otp
             WHERE email = ? AND codigo = ? AND usado = 0
             ORDER BY id DESC LIMIT 1'
        );
        $stmt->execute([$email, $codigo]);
        $otp = $stmt->fetch();

        if (!$otp) {
            return ['ok' => false, 'error' => 'Código OTP inválido o ya utilizado.'];
        }

        if (strtotime($otp['expira_en']) < time()) {
            return ['ok' => false, 'error' => 'El código OTP expiró. Solicita uno nuevo.'];
        }

        $this->db->prepare('UPDATE codigos_otp SET usado = 1 WHERE id = ?')->execute([$otp['id']]);

        $cStmt = $this->db->prepare('SELECT id FROM corredores WHERE LOWER(email) = ? LIMIT 1');
        $cStmt->execute([$email]);
        $corredor = $cStmt->fetch();

        if (!$corredor) {
            return ['ok' => false, 'error' => 'Corredor no encontrado.'];
        }

        $_SESSION['corredor_id'] = (int) $corredor['id'];
        return ['ok' => true, 'corredor_id' => (int) $corredor['id']];
    }
}
