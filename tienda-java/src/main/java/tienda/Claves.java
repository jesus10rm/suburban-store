package tienda;

import java.security.SecureRandom;
import org.bouncycastle.crypto.generators.OpenBSDBCrypt;

/** Hash y comprobación de contraseñas con bcrypt (compatible con password_verify de PHP). */
public final class Claves {
    private Claves() {}

    public static String cifrar(String clave) {
        byte[] sal = new byte[16];
        new SecureRandom().nextBytes(sal);
        return OpenBSDBCrypt.generate(clave.toCharArray(), sal, 12);
    }

    public static boolean coincide(String clave, String hash) {
        return OpenBSDBCrypt.checkPassword(hash, clave.toCharArray());
    }
}
