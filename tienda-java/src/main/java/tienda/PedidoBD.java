package tienda;

import java.sql.Date;

public class PedidoBD
{
    private int codigo;
    private Date fecha;
    private double importe;
    private int estado;

    public PedidoBD(int codigo, Date fecha, double importe, int estado)
    {
        this.codigo = codigo;
        this.fecha = fecha;
        this.importe = importe;
        this.estado = estado;
    }

    public int getCodigo() {
        return codigo;
    }

    public Date getFecha() {
        return fecha;
    }

    public double getImporte() {
        return importe;
    }

    public int getEstado() {
        return estado;
    }
}
