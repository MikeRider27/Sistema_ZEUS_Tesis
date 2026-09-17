--
-- PostgreSQL database dump
--

\restrict vZfHYIgqX6yroae8KC98ZfKyhajkJ749M36XpOyAPWIM7ciC2jTlfkiZcfNjLFs

-- Dumped from database version 16.14 (Debian 16.14-1.pgdg13+1)
-- Dumped by pg_dump version 16.15

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Name: digito_veri(character varying, numeric); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.digito_veri(p_numero character varying, p_basemax numeric DEFAULT 11) RETURNS numeric
    LANGUAGE plpgsql
    AS $$
declare
  v_total integer;
  v_resto smallint;
  k smallint;
  v_numero_aux smallint;
  v_numero_al varchar(255);
  v_caracter varchar(1);
  v_digit numeric;
begin
  for i in 1..LENGTH(p_numero) loop
    v_caracter = UPPER(SUBSTR(p_numero, i, 1));
   
    if ASCII(v_caracter) not between 48 and 57 then
      v_numero_al = concat(v_numero_al,ASCII(v_caracter));
    else
      v_numero_al = concat(v_numero_al,v_caracter);
    end if;
   
  end loop;

  k = 2;
  v_total = 0;
  for i in reverse LENGTH(v_numero_al)..1 loop
    if k > p_basemax then
      k = 2;
    end if;
    v_numero_aux = (SUBSTR(v_numero_al, i, 1))::integer;
    v_total = v_total + v_numero_aux * k;
    k = k + 1;
  end loop;
  v_resto = MOD(v_total, 11);
  if v_resto > 1 then
    v_digit = 11 - v_resto;
  else
    v_Digit = 0;
  end if;
  return v_Digit;
end;
$$;


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: ajuste; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.ajuste (
    id_ajuste integer NOT NULL,
    fecha date NOT NULL,
    id_estado integer NOT NULL,
    id_usu integer NOT NULL,
    id_sucursal integer
);


--
-- Name: ajuste_id_ajuste_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.ajuste_id_ajuste_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: ajuste_id_ajuste_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.ajuste_id_ajuste_seq OWNED BY public.ajuste.id_ajuste;


--
-- Name: aperturacierrecaja; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.aperturacierrecaja (
    id_apcica integer NOT NULL,
    monto_inicio integer NOT NULL,
    monto_cierre integer,
    id_caja integer NOT NULL,
    id_usu integer NOT NULL,
    id_estado integer NOT NULL,
    id_sucursal integer NOT NULL,
    fecha_inicio date,
    hora_inicio time with time zone,
    fecha_cierre date,
    hora_cierre time with time zone
);


--
-- Name: aperturacierrecaja_id_apcica_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.aperturacierrecaja_id_apcica_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: aperturacierrecaja_id_apcica_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.aperturacierrecaja_id_apcica_seq OWNED BY public.aperturacierrecaja.id_apcica;


--
-- Name: arqueo; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.arqueo (
    id_arqueo integer NOT NULL,
    fecha date NOT NULL,
    id_apcica integer NOT NULL,
    id_deno integer NOT NULL,
    id_forma integer NOT NULL
);


--
-- Name: arqueo_id_arqueo_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.arqueo_id_arqueo_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: arqueo_id_arqueo_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.arqueo_id_arqueo_seq OWNED BY public.arqueo.id_arqueo;


--
-- Name: banco; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.banco (
    id_banco integer NOT NULL,
    ban_des character varying NOT NULL
);


--
-- Name: banco_id_banco_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.banco_id_banco_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: banco_id_banco_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.banco_id_banco_seq OWNED BY public.banco.id_banco;


--
-- Name: barrio; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.barrio (
    id_barrio integer NOT NULL,
    barr_des character varying NOT NULL,
    id_ciudad integer NOT NULL
);


--
-- Name: barrio_id_barrio_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.barrio_id_barrio_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: barrio_id_barrio_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.barrio_id_barrio_seq OWNED BY public.barrio.id_barrio;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: caja; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.caja (
    id_caja integer NOT NULL,
    caj_des character varying NOT NULL
);


--
-- Name: caja_id_caja_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.caja_id_caja_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: caja_id_caja_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.caja_id_caja_seq OWNED BY public.caja.id_caja;


--
-- Name: cargo; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cargo (
    id_cargo integer NOT NULL,
    car_des character varying NOT NULL
);


--
-- Name: cargo_id_cargo_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.cargo_id_cargo_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: cargo_id_cargo_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.cargo_id_cargo_seq OWNED BY public.cargo.id_cargo;


--
-- Name: ciudad; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.ciudad (
    id_ciudad integer NOT NULL,
    ciu_des character varying NOT NULL
);


--
-- Name: ciudad_id_ciudad_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.ciudad_id_ciudad_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: ciudad_id_ciudad_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.ciudad_id_ciudad_seq OWNED BY public.ciudad.id_ciudad;


--
-- Name: cliente; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cliente (
    id_cliente integer NOT NULL,
    cli_nombre character varying NOT NULL,
    cli_apellido character varying NOT NULL,
    cli_ci character varying NOT NULL,
    cli_telefono character varying NOT NULL,
    cli_direccion character varying NOT NULL,
    cli_fecha_nacimiento date NOT NULL,
    id_nacionalidad integer NOT NULL,
    id_ciudad integer NOT NULL,
    id_barrio integer NOT NULL
);


--
-- Name: cliente_id_cliente_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.cliente_id_cliente_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: cliente_id_cliente_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.cliente_id_cliente_seq OWNED BY public.cliente.id_cliente;


--
-- Name: cobros; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cobros (
    id_cobros integer NOT NULL,
    id_forma integer NOT NULL,
    id_ctacobrar integer NOT NULL,
    id_apcica integer NOT NULL,
    id_usu integer NOT NULL,
    id_estado integer NOT NULL,
    id_tarjetas integer NOT NULL,
    id_banco integer NOT NULL,
    fecha timestamp without time zone NOT NULL,
    referencia character varying NOT NULL
);


--
-- Name: cobros_id_cobros_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.cobros_id_cobros_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: cobros_id_cobros_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.cobros_id_cobros_seq OWNED BY public.cobros.id_cobros;


--
-- Name: color; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.color (
    id_color integer NOT NULL,
    col_des character varying NOT NULL
);


--
-- Name: color_id_color_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.color_id_color_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: color_id_color_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.color_id_color_seq OWNED BY public.color.id_color;


--
-- Name: combustible; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.combustible (
    id_combustible integer NOT NULL,
    comb_des character varying NOT NULL
);


--
-- Name: combustible_id_combustible_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.combustible_id_combustible_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: combustible_id_combustible_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.combustible_id_combustible_seq OWNED BY public.combustible.id_combustible;


--
-- Name: control_calidad; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.control_calidad (
    id_ccalidad integer NOT NULL,
    fecha date NOT NULL,
    id_sucursal integer NOT NULL,
    id_usu integer NOT NULL,
    id_trabreal integer NOT NULL,
    id_estado integer NOT NULL
);


--
-- Name: control_calidad_id_ccalidad_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.control_calidad_id_ccalidad_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: control_calidad_id_ccalidad_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.control_calidad_id_ccalidad_seq OWNED BY public.control_calidad.id_ccalidad;


--
-- Name: cuentas_acobrar; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cuentas_acobrar (
    id_ctacobrar integer NOT NULL,
    saldo integer NOT NULL,
    id_estado integer NOT NULL,
    monto integer NOT NULL,
    vencimiento date NOT NULL,
    id_factura integer NOT NULL
);


--
-- Name: cuentas_acobrar_id_ctacobrar_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.cuentas_acobrar_id_ctacobrar_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: cuentas_acobrar_id_ctacobrar_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.cuentas_acobrar_id_ctacobrar_seq OWNED BY public.cuentas_acobrar.id_ctacobrar;


--
-- Name: cuentas_apagar; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cuentas_apagar (
    id_ctapagar integer NOT NULL,
    id_compra integer NOT NULL,
    saldo integer NOT NULL,
    estado character varying NOT NULL,
    monto integer NOT NULL,
    vencimiento date NOT NULL
);


--
-- Name: damage; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.damage (
    id_damage integer NOT NULL,
    dama_des character varying NOT NULL
);


--
-- Name: damage_id_damage_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.damage_id_damage_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: damage_id_damage_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.damage_id_damage_seq OWNED BY public.damage.id_damage;


--
-- Name: denominacion; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.denominacion (
    id_deno integer NOT NULL,
    nombre character varying NOT NULL,
    valor numeric NOT NULL,
    moneda integer NOT NULL
);


--
-- Name: denominacion_id_deno_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.denominacion_id_deno_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: denominacion_id_deno_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.denominacion_id_deno_seq OWNED BY public.denominacion.id_deno;


--
-- Name: deposito; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.deposito (
    id_deposito integer NOT NULL,
    depo_des character varying NOT NULL,
    id_sucursal integer NOT NULL
);


--
-- Name: deposito_id_deposito_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.deposito_id_deposito_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: deposito_id_deposito_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.deposito_id_deposito_seq OWNED BY public.deposito.id_deposito;


--
-- Name: det_modelo; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.det_modelo (
    id_modelo integer NOT NULL,
    id_marca integer NOT NULL,
    id_tipvehiculo integer NOT NULL
);


--
-- Name: det_prep_pza; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.det_prep_pza (
    id_presupuesto integer NOT NULL,
    id_piezas integer NOT NULL,
    id_damage integer NOT NULL
);


--
-- Name: detalle_ajuste; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detalle_ajuste (
    id_ajuste integer NOT NULL,
    id_material integer NOT NULL,
    id_deposito integer NOT NULL,
    cantidad_ajuste character varying NOT NULL,
    id_motivoajuste integer NOT NULL
);


--
-- Name: material; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.material (
    id_material integer NOT NULL,
    descripcion character varying NOT NULL,
    precio integer NOT NULL,
    id_impuesto integer NOT NULL,
    id_unidad integer NOT NULL
);


--
-- Name: motivo_ajuste; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.motivo_ajuste (
    id_motivoajuste integer NOT NULL,
    motaj_des character varying NOT NULL
);


--
-- Name: detaajuste; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.detaajuste AS
 SELECT a.id_ajuste,
    a.id_material,
    m.descripcion,
    a.cantidad_ajuste,
    a.id_deposito,
    d.depo_des,
    a.id_motivoajuste,
    ma.motaj_des
   FROM public.detalle_ajuste a,
    public.material m,
    public.motivo_ajuste ma,
    public.deposito d
  WHERE ((a.id_material = m.id_material) AND (a.id_motivoajuste = ma.id_motivoajuste));


--
-- Name: detalle_compra; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detalle_compra (
    id_compra integer NOT NULL,
    id_material integer NOT NULL,
    cantidad integer NOT NULL
);


--
-- Name: detacompra; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.detacompra AS
 SELECT a.id_compra,
    a.id_material,
    m.descripcion,
    a.cantidad,
    m.precio,
    ( SELECT (a.cantidad * m.precio) AS exenta
          WHERE (m.id_impuesto = 3)) AS exenta,
    ( SELECT ((a.cantidad * m.precio) / 21) AS iva5
          WHERE (m.id_impuesto = 1)) AS iva5,
    ( SELECT ((a.cantidad * m.precio) / 11) AS iva10
          WHERE (m.id_impuesto = 2)) AS iva10,
    (a.cantidad * m.precio) AS subtotal
   FROM public.detalle_compra a,
    public.material m
  WHERE (a.id_material = m.id_material);


--
-- Name: detalle_ccalidad; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detalle_ccalidad (
    id_ccalidad integer NOT NULL,
    id_etapa integer NOT NULL,
    paso_control boolean NOT NULL
);


--
-- Name: detalle_diagnostico; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detalle_diagnostico (
    id_diagnostico integer NOT NULL,
    id_piezas integer NOT NULL,
    id_damage integer NOT NULL
);


--
-- Name: detalle_factura; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detalle_factura (
    id_factura integer NOT NULL,
    id_piezas integer NOT NULL,
    cantidad integer NOT NULL
);


--
-- Name: detalle_gmat; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detalle_gmat (
    id_gmaterial integer NOT NULL,
    id_material integer NOT NULL,
    id_deposito integer NOT NULL,
    cantidad integer NOT NULL
);


--
-- Name: detalle_ncreditocomp; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detalle_ncreditocomp (
    id_ncredcomp integer NOT NULL,
    id_material integer NOT NULL,
    id_deposito integer NOT NULL,
    cantidad integer NOT NULL
);


--
-- Name: detalle_ndebitocomp; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detalle_ndebitocomp (
    id_ndebcomp integer NOT NULL,
    id_material integer NOT NULL,
    id_deposito integer NOT NULL,
    cantidad integer NOT NULL
);


--
-- Name: detalle_ord_compra; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detalle_ord_compra (
    id_ord_compra integer NOT NULL,
    id_material integer NOT NULL,
    cantidad integer NOT NULL,
    det_factura boolean NOT NULL
);


--
-- Name: detalle_ord_piezas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detalle_ord_piezas (
    id_ordtrab integer NOT NULL,
    id_piezas integer NOT NULL,
    id_damage integer NOT NULL
);


--
-- Name: detalle_pedido; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detalle_pedido (
    id_pedido integer NOT NULL,
    id_material integer NOT NULL,
    cantidad integer NOT NULL,
    det_orden boolean NOT NULL
);


--
-- Name: detalle_remision; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detalle_remision (
    id_remision integer NOT NULL,
    id_material integer NOT NULL,
    cantidad character varying NOT NULL
);


--
-- Name: detalle_trab_real; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detalle_trab_real (
    id_trabreal integer NOT NULL,
    id_piezas integer NOT NULL,
    id_funcionario integer NOT NULL,
    fecha_inicio date NOT NULL,
    fecha_fin date NOT NULL
);


--
-- Name: detaord_compra; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.detaord_compra AS
 SELECT a.id_ord_compra,
    a.id_material,
    m.descripcion,
    a.cantidad,
    a.det_factura,
    m.precio,
    ( SELECT (a.cantidad * m.precio) AS exenta
          WHERE (m.id_impuesto = 3)) AS exenta,
    ( SELECT ((a.cantidad * m.precio) / 21) AS iva5
          WHERE (m.id_impuesto = 1)) AS iva5,
    ( SELECT ((a.cantidad * m.precio) / 11) AS iva10
          WHERE (m.id_impuesto = 2)) AS iva10,
    (a.cantidad * m.precio) AS subtotal
   FROM public.detalle_ord_compra a,
    public.material m
  WHERE (a.id_material = m.id_material);


--
-- Name: diagnostico; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.diagnostico (
    id_diagnostico integer NOT NULL,
    id_sucursal integer NOT NULL,
    id_usu integer NOT NULL,
    id_recepcion integer NOT NULL,
    id_estado integer NOT NULL,
    fecha date,
    hora time with time zone
);


--
-- Name: diagnostico_id_diagnostico_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.diagnostico_id_diagnostico_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: diagnostico_id_diagnostico_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.diagnostico_id_diagnostico_seq OWNED BY public.diagnostico.id_diagnostico;


--
-- Name: estado; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.estado (
    id_estado integer NOT NULL,
    est_des character varying NOT NULL
);


--
-- Name: estado_id_estado_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.estado_id_estado_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: estado_id_estado_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.estado_id_estado_seq OWNED BY public.estado.id_estado;


--
-- Name: etapas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.etapas (
    id_etapa integer NOT NULL,
    eta_des character varying NOT NULL
);


--
-- Name: etapas_id_etapa_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.etapas_id_etapa_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: etapas_id_etapa_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.etapas_id_etapa_seq OWNED BY public.etapas.id_etapa;


--
-- Name: factura; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.factura (
    id_factura integer NOT NULL,
    nro_factura integer NOT NULL,
    id_timbrado integer NOT NULL,
    fecha date NOT NULL,
    intervalo character varying NOT NULL,
    cantcuota integer NOT NULL,
    id_usu integer NOT NULL,
    tipo character varying NOT NULL,
    monto integer NOT NULL,
    id_estado integer NOT NULL,
    id_presupuesto integer NOT NULL,
    id_cliente integer NOT NULL,
    id_sucursal integer NOT NULL
);


--
-- Name: factura_compra; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.factura_compra (
    id_compra integer NOT NULL,
    cantcuota integer NOT NULL,
    nrofactura character varying NOT NULL,
    intervalo character varying NOT NULL,
    fecha date NOT NULL,
    tipo character varying NOT NULL,
    timbprov character varying NOT NULL,
    vencimiento date NOT NULL,
    id_proveedor integer NOT NULL,
    id_usu integer NOT NULL,
    id_estado integer NOT NULL,
    id_ord_compra integer NOT NULL,
    id_sucursal integer
);


--
-- Name: factura_compra_id_compra_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.factura_compra_id_compra_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: factura_compra_id_compra_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.factura_compra_id_compra_seq OWNED BY public.factura_compra.id_compra;


--
-- Name: factura_id_factura_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.factura_id_factura_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: factura_id_factura_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.factura_id_factura_seq OWNED BY public.factura.id_factura;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection character varying(255) NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: formapago; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.formapago (
    id_forma integer NOT NULL,
    for_nombre character varying NOT NULL
);


--
-- Name: formapago_id_forma_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.formapago_id_forma_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: formapago_id_forma_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.formapago_id_forma_seq OWNED BY public.formapago.id_forma;


--
-- Name: funcionario; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.funcionario (
    id_funcionario integer NOT NULL,
    fun_nombre character varying NOT NULL,
    fun_apellido character varying NOT NULL,
    fun_telefono numeric NOT NULL,
    fun_fecha_nacimieto date NOT NULL,
    fun_direccion character varying NOT NULL,
    id_cargo integer NOT NULL,
    id_ciudad integer NOT NULL,
    fun_ci character varying
);


--
-- Name: funcionario_id_funcionario_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.funcionario_id_funcionario_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: funcionario_id_funcionario_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.funcionario_id_funcionario_seq OWNED BY public.funcionario.id_funcionario;


--
-- Name: garantia; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.garantia (
    id_garantia integer NOT NULL,
    id_estado integer NOT NULL,
    fecha date NOT NULL,
    id_recepcion integer NOT NULL,
    id_sucursal integer NOT NULL,
    id_usu integer NOT NULL,
    id_motgar integer NOT NULL,
    aall_car boolean NOT NULL,
    otro_taller boolean NOT NULL,
    costo integer NOT NULL
);


--
-- Name: garantia_id_garantia_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.garantia_id_garantia_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: garantia_id_garantia_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.garantia_id_garantia_seq OWNED BY public.garantia.id_garantia;


--
-- Name: gest_material; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.gest_material (
    id_gmaterial integer NOT NULL,
    id_usu integer NOT NULL,
    fecha_hora timestamp without time zone NOT NULL,
    id_funcionario integer NOT NULL,
    id_estado integer NOT NULL,
    id_ordtrab integer NOT NULL,
    id_recepcion integer NOT NULL
);


--
-- Name: gest_material_id_gmaterial_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.gest_material_id_gmaterial_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: gest_material_id_gmaterial_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.gest_material_id_gmaterial_seq OWNED BY public.gest_material.id_gmaterial;


--
-- Name: grupo; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.grupo (
    id_grupo integer NOT NULL,
    gru_nombre character varying NOT NULL
);


--
-- Name: grupo_id_grupo_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.grupo_id_grupo_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: grupo_id_grupo_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.grupo_id_grupo_seq OWNED BY public.grupo.id_grupo;


--
-- Name: impuesto; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.impuesto (
    id_impuesto integer NOT NULL,
    imp_des character varying NOT NULL
);


--
-- Name: impuesto_id_impuesto_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.impuesto_id_impuesto_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: impuesto_id_impuesto_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.impuesto_id_impuesto_seq OWNED BY public.impuesto.id_impuesto;


--
-- Name: iva_compra; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.iva_compra (
    id_numero integer NOT NULL,
    id_compra integer NOT NULL,
    fecha date NOT NULL,
    tipo character varying NOT NULL,
    numero character varying NOT NULL,
    importe_total integer NOT NULL,
    imp_siniva real NOT NULL,
    iva10 real NOT NULL,
    imp_siva real NOT NULL,
    iva5 real NOT NULL,
    gravados_exentos character varying NOT NULL
);


--
-- Name: iva_compra_id_numero_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.iva_compra_id_numero_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: iva_compra_id_numero_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.iva_compra_id_numero_seq OWNED BY public.iva_compra.id_numero;


--
-- Name: iva_venta; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.iva_venta (
    id_num integer NOT NULL,
    id_factura integer NOT NULL,
    fecha date NOT NULL,
    tipo character varying NOT NULL,
    numero character varying NOT NULL,
    importe_total integer NOT NULL,
    imp_siniva real NOT NULL,
    iva10 real NOT NULL,
    imp_iva real NOT NULL,
    iva5 real NOT NULL
);


--
-- Name: iva_venta_id_num_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.iva_venta_id_num_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: iva_venta_id_num_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.iva_venta_id_num_seq OWNED BY public.iva_venta.id_num;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


--
-- Name: jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: marca; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.marca (
    id_marca integer NOT NULL,
    mar_des character varying NOT NULL
);


--
-- Name: marca_id_marca_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.marca_id_marca_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: marca_id_marca_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.marca_id_marca_seq OWNED BY public.marca.id_marca;


--
-- Name: marca_tarjeta; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.marca_tarjeta (
    id_martarje integer NOT NULL,
    tipo character varying NOT NULL
);


--
-- Name: marca_tarjeta_id_martarje_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.marca_tarjeta_id_martarje_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: marca_tarjeta_id_martarje_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.marca_tarjeta_id_martarje_seq OWNED BY public.marca_tarjeta.id_martarje;


--
-- Name: material_id_material_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.material_id_material_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: material_id_material_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.material_id_material_seq OWNED BY public.material.id_material;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: modelo; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.modelo (
    id_modelo integer NOT NULL,
    id_marca integer NOT NULL,
    mod_des character varying NOT NULL
);


--
-- Name: modulos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.modulos (
    id_modulo integer NOT NULL,
    modu_nombre character varying NOT NULL
);


--
-- Name: modulos_id_modulo_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.modulos_id_modulo_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: modulos_id_modulo_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.modulos_id_modulo_seq OWNED BY public.modulos.id_modulo;


--
-- Name: motivo_ajuste_id_motivoajuste_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.motivo_ajuste_id_motivoajuste_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: motivo_ajuste_id_motivoajuste_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.motivo_ajuste_id_motivoajuste_seq OWNED BY public.motivo_ajuste.id_motivoajuste;


--
-- Name: motivo_garantia; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.motivo_garantia (
    id_motgar integer NOT NULL,
    motg_descripcion character varying NOT NULL
);


--
-- Name: motivo_garantia_id_motgar_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.motivo_garantia_id_motgar_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: motivo_garantia_id_motgar_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.motivo_garantia_id_motgar_seq OWNED BY public.motivo_garantia.id_motgar;


--
-- Name: nacionalidad; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.nacionalidad (
    id_nacionalidad integer NOT NULL,
    nac_des character varying NOT NULL
);


--
-- Name: nacionalidad_id_nacionalidad_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.nacionalidad_id_nacionalidad_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: nacionalidad_id_nacionalidad_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.nacionalidad_id_nacionalidad_seq OWNED BY public.nacionalidad.id_nacionalidad;


--
-- Name: nivel; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.nivel (
    id_nivel integer NOT NULL,
    niv_des character varying NOT NULL
);


--
-- Name: nivel_id_nivel_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.nivel_id_nivel_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: nivel_id_nivel_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.nivel_id_nivel_seq OWNED BY public.nivel.id_nivel;


--
-- Name: nota_creditocomp; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.nota_creditocomp (
    id_ncredcomp integer NOT NULL,
    fecha date NOT NULL,
    numero integer NOT NULL,
    motivo character varying NOT NULL,
    id_estado integer NOT NULL,
    id_compra integer NOT NULL,
    id_usu integer NOT NULL,
    id_sucursal integer NOT NULL
);


--
-- Name: nota_creditocomp_id_ncredcomp_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.nota_creditocomp_id_ncredcomp_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: nota_creditocomp_id_ncredcomp_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.nota_creditocomp_id_ncredcomp_seq OWNED BY public.nota_creditocomp.id_ncredcomp;


--
-- Name: nota_debitocomp; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.nota_debitocomp (
    id_ndebcomp integer NOT NULL,
    fecha date NOT NULL,
    id_estado integer NOT NULL,
    numero integer NOT NULL,
    motivo character varying NOT NULL,
    id_compra integer NOT NULL,
    id_usu integer NOT NULL
);


--
-- Name: nota_debitocomp_id_ndebcomp_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.nota_debitocomp_id_ndebcomp_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: nota_debitocomp_id_ndebcomp_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.nota_debitocomp_id_ndebcomp_seq OWNED BY public.nota_debitocomp.id_ndebcomp;


--
-- Name: ord_compra; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.ord_compra (
    id_ord_compra integer NOT NULL,
    id_estado integer NOT NULL,
    fecha date NOT NULL,
    id_proveedor integer NOT NULL,
    id_pedido integer NOT NULL,
    id_usu integer NOT NULL,
    id_sucursal integer
);


--
-- Name: ord_compra_id_ord_compra_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.ord_compra_id_ord_compra_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: ord_compra_id_ord_compra_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.ord_compra_id_ord_compra_seq OWNED BY public.ord_compra.id_ord_compra;


--
-- Name: orden_trabajo; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.orden_trabajo (
    id_ordtrab integer NOT NULL,
    id_usu integer NOT NULL,
    fecha date NOT NULL,
    numero integer NOT NULL,
    id_presupuesto integer NOT NULL,
    id_estado integer NOT NULL,
    id_vehiculo integer NOT NULL,
    id_sucursal integer NOT NULL
);


--
-- Name: orden_trabajo_id_ordtrab_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.orden_trabajo_id_ordtrab_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: orden_trabajo_id_ordtrab_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.orden_trabajo_id_ordtrab_seq OWNED BY public.orden_trabajo.id_ordtrab;


--
-- Name: paginas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.paginas (
    id_pag integer NOT NULL,
    pag_direc character varying NOT NULL,
    pag_nombre character varying NOT NULL,
    id_modulo integer NOT NULL
);


--
-- Name: paginas_id_pag_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.paginas_id_pag_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: paginas_id_pag_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.paginas_id_pag_seq OWNED BY public.paginas.id_pag;


--
-- Name: pedido; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pedido (
    id_pedido integer NOT NULL,
    fecha date NOT NULL,
    id_usu integer NOT NULL,
    id_estado integer NOT NULL,
    observacion character varying NOT NULL,
    id_sucursal integer NOT NULL
);


--
-- Name: pedido_id_pedido_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pedido_id_pedido_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pedido_id_pedido_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pedido_id_pedido_seq OWNED BY public.pedido.id_pedido;


--
-- Name: permisos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.permisos (
    id_grupo integer NOT NULL,
    id_pag integer NOT NULL,
    leer boolean NOT NULL,
    insertar boolean NOT NULL,
    editar boolean NOT NULL,
    borrar boolean NOT NULL
);


--
-- Name: piezas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.piezas (
    id_piezas integer NOT NULL,
    pie_descripcion character varying NOT NULL,
    id_tipvehiculo integer NOT NULL,
    pie_precio integer NOT NULL,
    id_impuesto integer NOT NULL
);


--
-- Name: piezas_id_piezas_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.piezas_id_piezas_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: piezas_id_piezas_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.piezas_id_piezas_seq OWNED BY public.piezas.id_piezas;


--
-- Name: presupuesto; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.presupuesto (
    id_presupuesto integer NOT NULL,
    id_diagnostico integer NOT NULL,
    id_cliente integer NOT NULL,
    id_usu integer NOT NULL,
    fecha date NOT NULL,
    id_estado integer NOT NULL,
    id_sucursal integer NOT NULL
);


--
-- Name: presupuesto_id_presupuesto_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.presupuesto_id_presupuesto_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: presupuesto_id_presupuesto_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.presupuesto_id_presupuesto_seq OWNED BY public.presupuesto.id_presupuesto;


--
-- Name: proveedor; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.proveedor (
    id_proveedor integer NOT NULL,
    prov_razon_social character varying NOT NULL,
    prov_ruc character varying NOT NULL,
    prov_digito character varying,
    prov_direccion character varying NOT NULL,
    prov_telefono numeric NOT NULL,
    id_ciudad integer NOT NULL
);


--
-- Name: proveedor_id_proveedor_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.proveedor_id_proveedor_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: proveedor_id_proveedor_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.proveedor_id_proveedor_seq OWNED BY public.proveedor.id_proveedor;


--
-- Name: recaudaciones_adepositar; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.recaudaciones_adepositar (
    id_recaudaciones integer NOT NULL,
    id_arqueo integer NOT NULL,
    fecha date NOT NULL,
    monto integer NOT NULL,
    id_forma integer NOT NULL
);


--
-- Name: recaudaciones_adepositar_id_recaudaciones_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.recaudaciones_adepositar_id_recaudaciones_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: recaudaciones_adepositar_id_recaudaciones_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.recaudaciones_adepositar_id_recaudaciones_seq OWNED BY public.recaudaciones_adepositar.id_recaudaciones;


--
-- Name: recepcion; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.recepcion (
    id_recepcion integer NOT NULL,
    fecha date NOT NULL,
    id_cliente integer NOT NULL,
    id_vehiculo integer NOT NULL,
    id_combustible integer NOT NULL,
    id_nivel integer NOT NULL,
    kilometraje integer NOT NULL,
    key boolean NOT NULL,
    gato boolean NOT NULL,
    radio boolean NOT NULL,
    herramientas boolean NOT NULL,
    auxilio boolean NOT NULL,
    extintor boolean NOT NULL,
    tazas boolean NOT NULL,
    balizas boolean NOT NULL,
    eq_sonido boolean NOT NULL,
    id_estado integer NOT NULL,
    id_usu integer NOT NULL,
    id_sucursal integer NOT NULL
);


--
-- Name: recepcion_id_recepcion_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.recepcion_id_recepcion_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: recepcion_id_recepcion_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.recepcion_id_recepcion_seq OWNED BY public.recepcion.id_recepcion;


--
-- Name: remision; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.remision (
    id_remision integer NOT NULL,
    id_depositoorigen integer NOT NULL,
    id_depositodestino character varying NOT NULL,
    fecha_transferencia date NOT NULL,
    fecha_recibido date NOT NULL,
    observacion character varying NOT NULL,
    id_usu integer NOT NULL,
    id_estado integer NOT NULL
);


--
-- Name: remision_id_remision_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.remision_id_remision_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: remision_id_remision_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.remision_id_remision_seq OWNED BY public.remision.id_remision;


--
-- Name: seguro; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.seguro (
    id_seguro integer NOT NULL,
    seg_descripcion character varying NOT NULL,
    seg_direccion character varying NOT NULL,
    seg_telefono integer NOT NULL,
    seg_mail character varying NOT NULL
);


--
-- Name: seguro_id_seguro_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.seguro_id_seguro_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: seguro_id_seguro_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.seguro_id_seguro_seq OWNED BY public.seguro.id_seguro;


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id integer,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


--
-- Name: stock; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.stock (
    id_material integer NOT NULL,
    id_deposito integer NOT NULL,
    cantidad character varying NOT NULL
);


--
-- Name: sucursal; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sucursal (
    id_sucursal integer NOT NULL,
    suc_des character varying NOT NULL,
    suc_telefono character varying NOT NULL,
    suc_direccion character varying NOT NULL,
    suc_mail character varying NOT NULL
);


--
-- Name: sucursal_id_sucursal_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.sucursal_id_sucursal_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: sucursal_id_sucursal_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.sucursal_id_sucursal_seq OWNED BY public.sucursal.id_sucursal;


--
-- Name: tarjetas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.tarjetas (
    id_tarjetas integer NOT NULL,
    tar_des character varying NOT NULL,
    id_martarje integer NOT NULL
);


--
-- Name: tarjetas_id_tarjetas_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.tarjetas_id_tarjetas_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: tarjetas_id_tarjetas_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.tarjetas_id_tarjetas_seq OWNED BY public.tarjetas.id_tarjetas;


--
-- Name: timbrado; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.timbrado (
    id_timbrado integer NOT NULL,
    tim_numero character varying NOT NULL,
    tim_fechainicio date NOT NULL,
    tim_fechavecimiento date NOT NULL,
    tim_inicio character varying NOT NULL,
    tim_ultimo character varying NOT NULL,
    tim_actual character varying NOT NULL,
    tim_ruc character varying,
    id_tipo integer
);


--
-- Name: timbrado_id_timbrado_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.timbrado_id_timbrado_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: timbrado_id_timbrado_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.timbrado_id_timbrado_seq OWNED BY public.timbrado.id_timbrado;


--
-- Name: tipo_documento; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.tipo_documento (
    id_tipo integer NOT NULL,
    tipo_des character varying
);


--
-- Name: tipo_documento_id_tipo_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.tipo_documento_id_tipo_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: tipo_documento_id_tipo_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.tipo_documento_id_tipo_seq OWNED BY public.tipo_documento.id_tipo;


--
-- Name: tipo_vehiculo; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.tipo_vehiculo (
    id_tipvehiculo integer NOT NULL,
    tipo_des character varying NOT NULL
);


--
-- Name: tipo_vehiculo_id_tipvehiculo_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.tipo_vehiculo_id_tipvehiculo_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: tipo_vehiculo_id_tipvehiculo_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.tipo_vehiculo_id_tipvehiculo_seq OWNED BY public.tipo_vehiculo.id_tipvehiculo;


--
-- Name: trabajos_realizados; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.trabajos_realizados (
    id_trabreal integer NOT NULL,
    numero integer NOT NULL,
    id_usu integer NOT NULL,
    id_ordtrab integer NOT NULL,
    observacion character varying NOT NULL,
    id_estado integer NOT NULL,
    id_sucursal integer NOT NULL
);


--
-- Name: trabajos_realizados_id_trabreal_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.trabajos_realizados_id_trabreal_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: trabajos_realizados_id_trabreal_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.trabajos_realizados_id_trabreal_seq OWNED BY public.trabajos_realizados.id_trabreal;


--
-- Name: unidad_medida; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.unidad_medida (
    id_unidad integer NOT NULL,
    un_des character varying NOT NULL,
    abr character varying
);


--
-- Name: unidad_medida_id_unidad_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.unidad_medida_id_unidad_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: unidad_medida_id_unidad_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.unidad_medida_id_unidad_seq OWNED BY public.unidad_medida.id_unidad;


--
-- Name: usuario; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.usuario (
    id_usu integer NOT NULL,
    usu_nick character varying NOT NULL,
    usu_clave character varying NOT NULL,
    id_funcionario integer NOT NULL,
    id_grupo integer NOT NULL,
    id_sucursal integer NOT NULL,
    id_estado integer NOT NULL
);


--
-- Name: usuario_id_usu_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.usuario_id_usu_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: usuario_id_usu_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.usuario_id_usu_seq OWNED BY public.usuario.id_usu;


--
-- Name: v_apertura; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_apertura AS
 SELECT a.id_apcica,
    a.fecha_inicio,
    a.hora_inicio,
    (((a.fecha_inicio)::text || ' '::text) || (a.hora_inicio)::text) AS inicio,
    a.monto_inicio,
    a.fecha_cierre,
    a.hora_cierre,
    (((a.fecha_cierre)::text || ' '::text) || (a.hora_cierre)::text) AS fin,
    a.monto_cierre,
    a.id_caja,
    c.caj_des,
    a.id_usu,
    u.usu_nick,
    b.id_funcionario,
    (((b.fun_nombre)::text || ' '::text) || (b.fun_apellido)::text) AS empleado,
    a.id_estado,
    e.est_des,
    a.id_sucursal,
    s.suc_des
   FROM public.aperturacierrecaja a,
    public.usuario u,
    public.funcionario b,
    public.estado e,
    public.sucursal s,
    public.caja c
  WHERE ((a.id_usu = u.id_usu) AND (u.id_funcionario = b.id_funcionario) AND (a.id_caja = c.id_caja) AND (a.id_estado = e.id_estado) AND (a.id_sucursal = s.id_sucursal));


--
-- Name: v_detpedido; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_detpedido AS
 SELECT a.id_pedido,
    a.id_material,
    b.descripcion,
    (((b.descripcion)::text || ' '::text) || (c.abr)::text) AS mat_descri,
    a.cantidad
   FROM public.detalle_pedido a,
    public.material b,
    public.unidad_medida c
  WHERE ((a.id_material = b.id_material) AND (b.id_unidad = c.id_unidad));


--
-- Name: v_empleado; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_empleado AS
 SELECT a.id_funcionario,
    a.fun_ci,
    (((a.fun_nombre)::text || ' '::text) || (a.fun_apellido)::text) AS fun_nomape,
    a.fun_fecha_nacimieto,
    ( SELECT age((a.fun_fecha_nacimieto)::timestamp with time zone) AS age) AS edad,
    a.fun_direccion,
    a.fun_telefono,
    a.id_cargo,
    b.car_des,
    a.id_ciudad,
    c.ciu_des
   FROM public.funcionario a,
    public.cargo b,
    public.ciudad c
  WHERE ((a.id_cargo = b.id_cargo) AND (a.id_ciudad = c.id_ciudad));


--
-- Name: v_paginas; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_paginas AS
 SELECT a.id_pag,
    a.pag_direc,
    a.pag_nombre,
    b.id_modulo,
    b.modu_nombre
   FROM public.paginas a,
    public.modulos b
  WHERE (a.id_modulo = b.id_modulo);


--
-- Name: v_permisos; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_permisos AS
 SELECT a.id_pag,
    b.pag_direc,
    b.pag_nombre,
    b.id_modulo,
    c.modu_nombre,
    a.id_grupo,
    d.gru_nombre,
    a.leer,
    a.insertar,
    a.editar,
    a.borrar
   FROM (((public.permisos a
     JOIN public.paginas b ON ((b.id_pag = a.id_pag)))
     JOIN public.modulos c ON ((c.id_modulo = b.id_modulo)))
     JOIN public.grupo d ON ((d.id_grupo = a.id_grupo)));


--
-- Name: v_proveedor; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_proveedor AS
 SELECT a.id_proveedor,
    a.prov_razon_social,
    a.prov_ruc,
    a.prov_digito,
    a.prov_direccion,
    a.prov_telefono,
    (((a.prov_ruc)::text || ' - '::text) || (a.prov_digito)::text) AS ruc,
    a.id_ciudad,
    c.ciu_des
   FROM public.proveedor a,
    public.ciudad c
  WHERE (a.id_ciudad = c.id_ciudad);


--
-- Name: v_usuarios; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_usuarios AS
 SELECT a.id_usu,
    a.usu_nick,
    a.usu_clave,
    a.id_funcionario,
    b.fun_ci,
    b.fun_nombre,
    b.fun_apellido,
    b.fun_direccion,
    b.fun_telefono,
    b.fun_fecha_nacimieto,
    b.id_cargo,
    c.car_des,
    a.id_grupo,
    d.gru_nombre,
    a.id_sucursal,
    e.suc_des,
    a.id_estado,
    f.est_des
   FROM public.usuario a,
    public.funcionario b,
    public.cargo c,
    public.grupo d,
    public.sucursal e,
    public.estado f
  WHERE ((a.id_funcionario = b.id_funcionario) AND (b.id_cargo = c.id_cargo) AND (a.id_grupo = d.id_grupo) AND (a.id_sucursal = e.id_sucursal) AND (a.id_estado = f.id_estado));


--
-- Name: vehiculo; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.vehiculo (
    id_vehiculo integer NOT NULL,
    id_color integer NOT NULL,
    veh_amo character varying NOT NULL,
    veh_chapa character varying NOT NULL,
    veh_chasis character varying NOT NULL,
    id_seguro integer NOT NULL,
    id_modelo integer NOT NULL,
    id_marca integer NOT NULL,
    id_tipvehiculo integer NOT NULL
);


--
-- Name: v_vehiculo; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_vehiculo AS
 SELECT a.id_vehiculo,
    a.id_color,
    c.col_des,
    a.veh_amo,
    a.veh_chapa,
    a.veh_chasis,
    a.id_seguro,
    s.seg_descripcion,
    a.id_modelo,
    m.mod_des,
    a.id_marca,
    ma.mar_des,
    a.id_tipvehiculo,
    t.tipo_des
   FROM public.vehiculo a,
    public.tipo_vehiculo t,
    public.color c,
    public.marca ma,
    public.modelo m,
    public.seguro s
  WHERE ((a.id_color = c.id_color) AND (a.id_seguro = s.id_seguro) AND (a.id_modelo = m.id_modelo) AND (a.id_marca = ma.id_marca) AND (a.id_tipvehiculo = t.id_tipvehiculo));


--
-- Name: vajuste; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.vajuste AS
 SELECT a.id_ajuste,
    a.id_usu,
    b.usu_nick,
    b.id_funcionario,
    (((v.fun_nombre)::text || ' '::text) || (v.fun_apellido)::text) AS empleado,
    ( SELECT to_char((a.fecha)::timestamp with time zone, 'DD/MM/YYYY'::text) AS to_char) AS fecha,
    a.id_estado,
    c.est_des,
    b.id_sucursal,
    s.suc_des
   FROM public.ajuste a,
    public.funcionario v,
    public.usuario b,
    public.estado c,
    public.sucursal s
  WHERE ((a.id_usu = b.id_usu) AND (a.id_estado = c.id_estado) AND (b.id_funcionario = v.id_funcionario) AND (a.id_sucursal = s.id_sucursal))
  ORDER BY a.id_ajuste;


--
-- Name: vdetadiagnostico; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.vdetadiagnostico AS
 SELECT a.id_diagnostico,
    a.id_piezas,
    b.pie_descripcion,
    a.id_damage,
    d.dama_des
   FROM public.detalle_diagnostico a,
    public.piezas b,
    public.damage d
  WHERE ((a.id_piezas = b.id_piezas) AND (a.id_damage = d.id_damage));


--
-- Name: vdiagnos; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.vdiagnos AS
 SELECT a.id_diagnostico,
    a.id_usu,
    b.usu_nick,
    b.id_funcionario,
    (((v.fun_nombre)::text || ' '::text) || (v.fun_apellido)::text) AS empleado,
    a.fecha,
    a.hora,
    (((a.fecha)::text || ' '::text) || (a.hora)::text) AS fech,
    a.id_estado,
    c.est_des,
    a.id_recepcion,
    b.id_sucursal,
    s.suc_des
   FROM public.diagnostico a,
    public.funcionario v,
    public.usuario b,
    public.estado c,
    public.sucursal s
  WHERE ((a.id_usu = b.id_usu) AND (a.id_estado = c.id_estado) AND (b.id_funcionario = v.id_funcionario) AND (a.id_sucursal = s.id_sucursal))
  ORDER BY a.id_diagnostico;


--
-- Name: vehiculo_id_vehiculo_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.vehiculo_id_vehiculo_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: vehiculo_id_vehiculo_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.vehiculo_id_vehiculo_seq OWNED BY public.vehiculo.id_vehiculo;


--
-- Name: vfacturacompra; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.vfacturacompra AS
 SELECT a.id_compra,
    a.cantcuota,
    a.nrofactura,
    a.intervalo,
    a.fecha,
    a.tipo,
    a.timbprov,
    a.vencimiento,
    a.id_proveedor,
    c.prov_razon_social,
    c.prov_ruc,
    c.prov_digito,
    (((((c.prov_razon_social)::text || ' '::text) || (c.prov_ruc)::text) || ' - '::text) || (c.prov_digito)::text) AS ruc,
    a.id_usu,
    u.usu_nick,
    (((b.fun_nombre)::text || ' '::text) || (b.fun_apellido)::text) AS empleado,
    ( SELECT COALESCE(sum((detalle_compra.cantidad * material.precio)), (0)::bigint) AS sum
           FROM public.detalle_compra,
            public.material
          WHERE ((detalle_compra.id_compra = a.id_compra) AND (detalle_compra.id_material = material.id_material))) AS total,
    a.id_estado,
    e.est_des,
    a.id_ord_compra,
    a.id_sucursal,
    s.suc_des
   FROM public.factura_compra a,
    public.funcionario b,
    public.proveedor c,
    public.estado e,
    public.usuario u,
    public.sucursal s
  WHERE ((a.id_usu = u.id_usu) AND (a.id_proveedor = c.id_proveedor) AND (a.id_estado = e.id_estado) AND (u.id_funcionario = b.id_funcionario) AND (a.id_sucursal = s.id_sucursal))
  ORDER BY a.id_compra;


--
-- Name: vordencab; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.vordencab AS
 SELECT a.id_ord_compra,
    a.id_estado,
    e.est_des,
    a.fecha,
    a.id_proveedor,
    c.prov_razon_social,
    c.prov_ruc,
    c.prov_digito,
    (((((c.prov_razon_social)::text || ' '::text) || (c.prov_ruc)::text) || ' - '::text) || (c.prov_digito)::text) AS ruc,
    a.id_pedido,
    a.id_usu,
    u.usu_nick,
    (((b.fun_nombre)::text || ' '::text) || (b.fun_apellido)::text) AS empleado,
    ( SELECT COALESCE(sum((detalle_ord_compra.cantidad * material.precio)), (0)::bigint) AS sum
           FROM public.detalle_ord_compra,
            public.material
          WHERE ((detalle_ord_compra.id_ord_compra = a.id_ord_compra) AND (detalle_ord_compra.id_material = material.id_material))) AS total,
    a.id_sucursal,
    s.suc_des
   FROM public.ord_compra a,
    public.funcionario b,
    public.proveedor c,
    public.estado e,
    public.usuario u,
    public.sucursal s
  WHERE ((a.id_usu = u.id_usu) AND (a.id_proveedor = c.id_proveedor) AND (a.id_estado = e.id_estado) AND (u.id_funcionario = b.id_funcionario) AND (a.id_sucursal = s.id_sucursal))
  ORDER BY a.id_ord_compra;


--
-- Name: vpedido; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.vpedido AS
 SELECT a.id_pedido,
    a.id_usu,
    b.usu_nick,
    b.id_funcionario,
    (((v.fun_nombre)::text || ' '::text) || (v.fun_apellido)::text) AS empleado,
    ( SELECT to_char((a.fecha)::timestamp with time zone, 'DD/MM/YYYY'::text) AS to_char) AS fecha,
    a.id_estado,
    c.est_des,
    a.observacion,
    b.id_sucursal,
    s.suc_des,
    ( SELECT sum(detalle_pedido.cantidad) AS sum
           FROM public.detalle_pedido
          WHERE (detalle_pedido.id_pedido = a.id_pedido)) AS total
   FROM public.pedido a,
    public.funcionario v,
    public.usuario b,
    public.estado c,
    public.sucursal s
  WHERE ((a.id_usu = b.id_usu) AND (a.id_estado = c.id_estado) AND (b.id_funcionario = v.id_funcionario) AND (a.id_sucursal = s.id_sucursal))
  ORDER BY a.id_pedido;


--
-- Name: vrecep; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.vrecep AS
 SELECT a.id_recepcion,
    a.fecha,
    a.id_usu,
    (((f.fun_nombre)::text || ' '::text) || (f.fun_apellido)::text) AS fun,
    a.id_cliente,
    (((((v.cli_nombre)::text || ' '::text) || (v.cli_apellido)::text) || ' - '::text) || (v.cli_ci)::text) AS cli,
    ((((v.cli_nombre)::text || ' '::text) || (v.cli_apellido)::text) || ' - '::text) AS clie,
    v.cli_ci,
    v.cli_telefono,
    v.cli_direccion,
    a.id_vehiculo,
    k.veh_chapa,
    k.veh_chasis,
    k.veh_amo,
    k.id_modelo,
    m.mod_des,
    k.id_marca,
    ma.mar_des,
    k.id_color,
    col.col_des,
    k.id_tipvehiculo,
    t.tipo_des,
    (((((ma.mar_des)::text || ' '::text) || (m.mod_des)::text) || ' - '::text) || (k.veh_amo)::text) AS vehi,
    k.id_seguro,
    se.seg_descripcion,
    a.id_combustible,
    co.comb_des,
    a.id_estado,
    c.est_des,
    a.id_nivel,
    n.niv_des,
    a.kilometraje,
    a.key,
    a.gato,
    a.radio,
    a.herramientas,
    a.auxilio,
    a.extintor,
    a.tazas,
    a.balizas,
    a.eq_sonido,
    b.id_sucursal,
    s.suc_des
   FROM public.recepcion a,
    public.cliente v,
    public.usuario b,
    public.vehiculo k,
    public.funcionario f,
    public.estado c,
    public.sucursal s,
    public.seguro se,
    public.marca ma,
    public.modelo m,
    public.nivel n,
    public.combustible co,
    public.tipo_vehiculo t,
    public.color col
  WHERE ((a.id_usu = b.id_usu) AND (a.id_estado = c.id_estado) AND (b.id_funcionario = f.id_funcionario) AND (a.id_sucursal = s.id_sucursal) AND (a.id_cliente = v.id_cliente) AND (a.id_vehiculo = k.id_vehiculo) AND (a.id_combustible = co.id_combustible) AND (a.id_nivel = n.id_nivel) AND (k.id_marca = ma.id_marca) AND (k.id_modelo = m.id_modelo) AND (k.id_seguro = se.id_seguro) AND (k.id_tipvehiculo = t.id_tipvehiculo) AND (k.id_color = col.id_color))
  ORDER BY a.id_recepcion;


--
-- Name: ajuste id_ajuste; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ajuste ALTER COLUMN id_ajuste SET DEFAULT nextval('public.ajuste_id_ajuste_seq'::regclass);


--
-- Name: aperturacierrecaja id_apcica; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.aperturacierrecaja ALTER COLUMN id_apcica SET DEFAULT nextval('public.aperturacierrecaja_id_apcica_seq'::regclass);


--
-- Name: arqueo id_arqueo; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.arqueo ALTER COLUMN id_arqueo SET DEFAULT nextval('public.arqueo_id_arqueo_seq'::regclass);


--
-- Name: banco id_banco; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.banco ALTER COLUMN id_banco SET DEFAULT nextval('public.banco_id_banco_seq'::regclass);


--
-- Name: barrio id_barrio; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.barrio ALTER COLUMN id_barrio SET DEFAULT nextval('public.barrio_id_barrio_seq'::regclass);


--
-- Name: caja id_caja; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.caja ALTER COLUMN id_caja SET DEFAULT nextval('public.caja_id_caja_seq'::regclass);


--
-- Name: cargo id_cargo; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cargo ALTER COLUMN id_cargo SET DEFAULT nextval('public.cargo_id_cargo_seq'::regclass);


--
-- Name: ciudad id_ciudad; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ciudad ALTER COLUMN id_ciudad SET DEFAULT nextval('public.ciudad_id_ciudad_seq'::regclass);


--
-- Name: cliente id_cliente; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cliente ALTER COLUMN id_cliente SET DEFAULT nextval('public.cliente_id_cliente_seq'::regclass);


--
-- Name: cobros id_cobros; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cobros ALTER COLUMN id_cobros SET DEFAULT nextval('public.cobros_id_cobros_seq'::regclass);


--
-- Name: color id_color; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.color ALTER COLUMN id_color SET DEFAULT nextval('public.color_id_color_seq'::regclass);


--
-- Name: combustible id_combustible; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.combustible ALTER COLUMN id_combustible SET DEFAULT nextval('public.combustible_id_combustible_seq'::regclass);


--
-- Name: control_calidad id_ccalidad; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.control_calidad ALTER COLUMN id_ccalidad SET DEFAULT nextval('public.control_calidad_id_ccalidad_seq'::regclass);


--
-- Name: cuentas_acobrar id_ctacobrar; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cuentas_acobrar ALTER COLUMN id_ctacobrar SET DEFAULT nextval('public.cuentas_acobrar_id_ctacobrar_seq'::regclass);


--
-- Name: damage id_damage; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.damage ALTER COLUMN id_damage SET DEFAULT nextval('public.damage_id_damage_seq'::regclass);


--
-- Name: denominacion id_deno; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.denominacion ALTER COLUMN id_deno SET DEFAULT nextval('public.denominacion_id_deno_seq'::regclass);


--
-- Name: deposito id_deposito; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.deposito ALTER COLUMN id_deposito SET DEFAULT nextval('public.deposito_id_deposito_seq'::regclass);


--
-- Name: diagnostico id_diagnostico; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.diagnostico ALTER COLUMN id_diagnostico SET DEFAULT nextval('public.diagnostico_id_diagnostico_seq'::regclass);


--
-- Name: estado id_estado; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.estado ALTER COLUMN id_estado SET DEFAULT nextval('public.estado_id_estado_seq'::regclass);


--
-- Name: etapas id_etapa; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.etapas ALTER COLUMN id_etapa SET DEFAULT nextval('public.etapas_id_etapa_seq'::regclass);


--
-- Name: factura id_factura; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura ALTER COLUMN id_factura SET DEFAULT nextval('public.factura_id_factura_seq'::regclass);


--
-- Name: factura_compra id_compra; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura_compra ALTER COLUMN id_compra SET DEFAULT nextval('public.factura_compra_id_compra_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: formapago id_forma; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.formapago ALTER COLUMN id_forma SET DEFAULT nextval('public.formapago_id_forma_seq'::regclass);


--
-- Name: funcionario id_funcionario; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.funcionario ALTER COLUMN id_funcionario SET DEFAULT nextval('public.funcionario_id_funcionario_seq'::regclass);


--
-- Name: garantia id_garantia; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.garantia ALTER COLUMN id_garantia SET DEFAULT nextval('public.garantia_id_garantia_seq'::regclass);


--
-- Name: gest_material id_gmaterial; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gest_material ALTER COLUMN id_gmaterial SET DEFAULT nextval('public.gest_material_id_gmaterial_seq'::regclass);


--
-- Name: grupo id_grupo; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.grupo ALTER COLUMN id_grupo SET DEFAULT nextval('public.grupo_id_grupo_seq'::regclass);


--
-- Name: impuesto id_impuesto; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.impuesto ALTER COLUMN id_impuesto SET DEFAULT nextval('public.impuesto_id_impuesto_seq'::regclass);


--
-- Name: iva_compra id_numero; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.iva_compra ALTER COLUMN id_numero SET DEFAULT nextval('public.iva_compra_id_numero_seq'::regclass);


--
-- Name: iva_venta id_num; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.iva_venta ALTER COLUMN id_num SET DEFAULT nextval('public.iva_venta_id_num_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: marca id_marca; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.marca ALTER COLUMN id_marca SET DEFAULT nextval('public.marca_id_marca_seq'::regclass);


--
-- Name: marca_tarjeta id_martarje; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.marca_tarjeta ALTER COLUMN id_martarje SET DEFAULT nextval('public.marca_tarjeta_id_martarje_seq'::regclass);


--
-- Name: material id_material; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.material ALTER COLUMN id_material SET DEFAULT nextval('public.material_id_material_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: modulos id_modulo; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.modulos ALTER COLUMN id_modulo SET DEFAULT nextval('public.modulos_id_modulo_seq'::regclass);


--
-- Name: motivo_ajuste id_motivoajuste; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.motivo_ajuste ALTER COLUMN id_motivoajuste SET DEFAULT nextval('public.motivo_ajuste_id_motivoajuste_seq'::regclass);


--
-- Name: motivo_garantia id_motgar; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.motivo_garantia ALTER COLUMN id_motgar SET DEFAULT nextval('public.motivo_garantia_id_motgar_seq'::regclass);


--
-- Name: nacionalidad id_nacionalidad; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nacionalidad ALTER COLUMN id_nacionalidad SET DEFAULT nextval('public.nacionalidad_id_nacionalidad_seq'::regclass);


--
-- Name: nivel id_nivel; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nivel ALTER COLUMN id_nivel SET DEFAULT nextval('public.nivel_id_nivel_seq'::regclass);


--
-- Name: nota_creditocomp id_ncredcomp; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nota_creditocomp ALTER COLUMN id_ncredcomp SET DEFAULT nextval('public.nota_creditocomp_id_ncredcomp_seq'::regclass);


--
-- Name: nota_debitocomp id_ndebcomp; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nota_debitocomp ALTER COLUMN id_ndebcomp SET DEFAULT nextval('public.nota_debitocomp_id_ndebcomp_seq'::regclass);


--
-- Name: ord_compra id_ord_compra; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ord_compra ALTER COLUMN id_ord_compra SET DEFAULT nextval('public.ord_compra_id_ord_compra_seq'::regclass);


--
-- Name: orden_trabajo id_ordtrab; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orden_trabajo ALTER COLUMN id_ordtrab SET DEFAULT nextval('public.orden_trabajo_id_ordtrab_seq'::regclass);


--
-- Name: paginas id_pag; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.paginas ALTER COLUMN id_pag SET DEFAULT nextval('public.paginas_id_pag_seq'::regclass);


--
-- Name: pedido id_pedido; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pedido ALTER COLUMN id_pedido SET DEFAULT nextval('public.pedido_id_pedido_seq'::regclass);


--
-- Name: piezas id_piezas; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.piezas ALTER COLUMN id_piezas SET DEFAULT nextval('public.piezas_id_piezas_seq'::regclass);


--
-- Name: presupuesto id_presupuesto; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.presupuesto ALTER COLUMN id_presupuesto SET DEFAULT nextval('public.presupuesto_id_presupuesto_seq'::regclass);


--
-- Name: proveedor id_proveedor; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.proveedor ALTER COLUMN id_proveedor SET DEFAULT nextval('public.proveedor_id_proveedor_seq'::regclass);


--
-- Name: recaudaciones_adepositar id_recaudaciones; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recaudaciones_adepositar ALTER COLUMN id_recaudaciones SET DEFAULT nextval('public.recaudaciones_adepositar_id_recaudaciones_seq'::regclass);


--
-- Name: recepcion id_recepcion; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recepcion ALTER COLUMN id_recepcion SET DEFAULT nextval('public.recepcion_id_recepcion_seq'::regclass);


--
-- Name: remision id_remision; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.remision ALTER COLUMN id_remision SET DEFAULT nextval('public.remision_id_remision_seq'::regclass);


--
-- Name: seguro id_seguro; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.seguro ALTER COLUMN id_seguro SET DEFAULT nextval('public.seguro_id_seguro_seq'::regclass);


--
-- Name: sucursal id_sucursal; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sucursal ALTER COLUMN id_sucursal SET DEFAULT nextval('public.sucursal_id_sucursal_seq'::regclass);


--
-- Name: tarjetas id_tarjetas; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tarjetas ALTER COLUMN id_tarjetas SET DEFAULT nextval('public.tarjetas_id_tarjetas_seq'::regclass);


--
-- Name: timbrado id_timbrado; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.timbrado ALTER COLUMN id_timbrado SET DEFAULT nextval('public.timbrado_id_timbrado_seq'::regclass);


--
-- Name: tipo_documento id_tipo; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tipo_documento ALTER COLUMN id_tipo SET DEFAULT nextval('public.tipo_documento_id_tipo_seq'::regclass);


--
-- Name: tipo_vehiculo id_tipvehiculo; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tipo_vehiculo ALTER COLUMN id_tipvehiculo SET DEFAULT nextval('public.tipo_vehiculo_id_tipvehiculo_seq'::regclass);


--
-- Name: trabajos_realizados id_trabreal; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.trabajos_realizados ALTER COLUMN id_trabreal SET DEFAULT nextval('public.trabajos_realizados_id_trabreal_seq'::regclass);


--
-- Name: unidad_medida id_unidad; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.unidad_medida ALTER COLUMN id_unidad SET DEFAULT nextval('public.unidad_medida_id_unidad_seq'::regclass);


--
-- Name: usuario id_usu; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuario ALTER COLUMN id_usu SET DEFAULT nextval('public.usuario_id_usu_seq'::regclass);


--
-- Name: vehiculo id_vehiculo; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vehiculo ALTER COLUMN id_vehiculo SET DEFAULT nextval('public.vehiculo_id_vehiculo_seq'::regclass);


--
-- Data for Name: ajuste; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.ajuste (id_ajuste, fecha, id_estado, id_usu, id_sucursal) FROM stdin;
1	2019-11-25	2	1	1
2	2019-11-25	2	1	1
\.


--
-- Data for Name: aperturacierrecaja; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.aperturacierrecaja (id_apcica, monto_inicio, monto_cierre, id_caja, id_usu, id_estado, id_sucursal, fecha_inicio, hora_inicio, fecha_cierre, hora_cierre) FROM stdin;
1	50000	\N	1	1	0	1	2019-11-14	22:47:10.317032-03	\N	\N
\.


--
-- Data for Name: arqueo; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.arqueo (id_arqueo, fecha, id_apcica, id_deno, id_forma) FROM stdin;
\.


--
-- Data for Name: banco; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.banco (id_banco, ban_des) FROM stdin;
1	BANCO VISION
2	NO APLICA
\.


--
-- Data for Name: barrio; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.barrio (id_barrio, barr_des, id_ciudad) FROM stdin;
1	Zeballos Cue	1
\.


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: caja; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.caja (id_caja, caj_des) FROM stdin;
2	Caja Nº 2
1	Caja Nº 1
3	Caja Nº 3
\.


--
-- Data for Name: cargo; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cargo (id_cargo, car_des) FROM stdin;
2	Gerente General
3	Jefe de Compras
4	Encargado de Compras
5	Jefe de Taller
6	Recepcionista
7	Supervisor de Caja
8	Cajero
1	ADMINISTRADOR
\.


--
-- Data for Name: ciudad; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.ciudad (id_ciudad, ciu_des) FROM stdin;
1	ASUNCION
3	LUQUE
4	SAN LORENZO
5	CAPIATA
6	LAMBARE
7	Fernando de la Mora
8	LIMPIO
9	ÑEMBY
2	AREGUA
10	GUARAMBARE
11	ITA
12	ITAGUA
13	J. Augusto Salivar
14	Mariano Roque Alonso
15	Nueva Italia
16	SAN ANTONIO
17	Villa Elisa
18	VILLETA
19	YPACARAI
20	YPANE
\.


--
-- Data for Name: cliente; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cliente (id_cliente, cli_nombre, cli_apellido, cli_ci, cli_telefono, cli_direccion, cli_fecha_nacimiento, id_nacionalidad, id_ciudad, id_barrio) FROM stdin;
1	Angel	Cabañas	4555896	0982562512	Moises Bertoni	1993-02-06	1	1	1
2	Michal	Winchester	6552665	0985636186	PratGill	1991-02-01	1	1	1
\.


--
-- Data for Name: cobros; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cobros (id_cobros, id_forma, id_ctacobrar, id_apcica, id_usu, id_estado, id_tarjetas, id_banco, fecha, referencia) FROM stdin;
\.


--
-- Data for Name: color; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.color (id_color, col_des) FROM stdin;
1	NEGRO
2	BLANCO
3	ROJO
4	AZUL
5	VERDE
6	AMARILLO
7	NARANJA
8	GRIS
9	CELESTE
10	BORDO
11	ROSADO
12	CREMA
13	CHAMPAGNE
14	MARRON
15	MORADO
16	LILA
17	FUXIA
\.


--
-- Data for Name: combustible; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.combustible (id_combustible, comb_des) FROM stdin;
1	Diesel
2	Nafta
\.


--
-- Data for Name: control_calidad; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.control_calidad (id_ccalidad, fecha, id_sucursal, id_usu, id_trabreal, id_estado) FROM stdin;
\.


--
-- Data for Name: cuentas_acobrar; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cuentas_acobrar (id_ctacobrar, saldo, id_estado, monto, vencimiento, id_factura) FROM stdin;
\.


--
-- Data for Name: cuentas_apagar; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cuentas_apagar (id_ctapagar, id_compra, saldo, estado, monto, vencimiento) FROM stdin;
\.


--
-- Data for Name: damage; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.damage (id_damage, dama_des) FROM stdin;
1	Superficial
2	Leve
3	Medio
4	Fuerte
\.


--
-- Data for Name: denominacion; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.denominacion (id_deno, nombre, valor, moneda) FROM stdin;
1	Billete 100.000	100000	1
2	Billete 50.000	50000	1
3	Billete 20.000	20000	1
4	Billete 10.000	10000	1
5	Billete 5.000	5000	1
6	Billete 2.000	2000	1
7	Moneda 1.000	1000	1
8	Moneda 500	500	1
9	Moneda 100	100	1
10	Moneda 50	50	1
\.


--
-- Data for Name: deposito; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.deposito (id_deposito, depo_des, id_sucursal) FROM stdin;
1	Central	1
2	Deposito SUC. ITAUGUA	2
3	Deposito SUC. LUQUE	3
4	Deposito SUC. CDE	4
\.


--
-- Data for Name: det_modelo; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.det_modelo (id_modelo, id_marca, id_tipvehiculo) FROM stdin;
1	1	1
2	2	1
\.


--
-- Data for Name: det_prep_pza; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.det_prep_pza (id_presupuesto, id_piezas, id_damage) FROM stdin;
1	1	2
\.


--
-- Data for Name: detalle_ajuste; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.detalle_ajuste (id_ajuste, id_material, id_deposito, cantidad_ajuste, id_motivoajuste) FROM stdin;
\.


--
-- Data for Name: detalle_ccalidad; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.detalle_ccalidad (id_ccalidad, id_etapa, paso_control) FROM stdin;
\.


--
-- Data for Name: detalle_compra; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.detalle_compra (id_compra, id_material, cantidad) FROM stdin;
1	1	6
1	2	3
1	3	6
1	4	4
\.


--
-- Data for Name: detalle_diagnostico; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.detalle_diagnostico (id_diagnostico, id_piezas, id_damage) FROM stdin;
1	1	2
2	1	2
3	1	2
\.


--
-- Data for Name: detalle_factura; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.detalle_factura (id_factura, id_piezas, cantidad) FROM stdin;
1	1	1
\.


--
-- Data for Name: detalle_gmat; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.detalle_gmat (id_gmaterial, id_material, id_deposito, cantidad) FROM stdin;
\.


--
-- Data for Name: detalle_ncreditocomp; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.detalle_ncreditocomp (id_ncredcomp, id_material, id_deposito, cantidad) FROM stdin;
\.


--
-- Data for Name: detalle_ndebitocomp; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.detalle_ndebitocomp (id_ndebcomp, id_material, id_deposito, cantidad) FROM stdin;
\.


--
-- Data for Name: detalle_ord_compra; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.detalle_ord_compra (id_ord_compra, id_material, cantidad, det_factura) FROM stdin;
1	3	6	f
1	4	4	f
1	1	6	f
1	2	3	f
\.


--
-- Data for Name: detalle_ord_piezas; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.detalle_ord_piezas (id_ordtrab, id_piezas, id_damage) FROM stdin;
\.


--
-- Data for Name: detalle_pedido; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.detalle_pedido (id_pedido, id_material, cantidad, det_orden) FROM stdin;
3	20	5	f
3	19	5	f
3	17	5	f
1	1	6	t
1	2	3	t
1	3	6	t
1	4	4	t
10	21	5	f
12	19	5	f
\.


--
-- Data for Name: detalle_remision; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.detalle_remision (id_remision, id_material, cantidad) FROM stdin;
\.


--
-- Data for Name: detalle_trab_real; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.detalle_trab_real (id_trabreal, id_piezas, id_funcionario, fecha_inicio, fecha_fin) FROM stdin;
\.


--
-- Data for Name: diagnostico; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.diagnostico (id_diagnostico, id_sucursal, id_usu, id_recepcion, id_estado, fecha, hora) FROM stdin;
1	1	1	1	2	2019-11-19	23:18:49.332331-03
2	1	1	3	7	2019-11-25	11:49:54.224308-03
3	1	1	4	6	2019-11-25	12:14:51.665588-03
\.


--
-- Data for Name: estado; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.estado (id_estado, est_des) FROM stdin;
0	ANULADO
1	VIGENTE
2	PENDIENTE
3	APROBADO
4	ABIERTA
5	BLOQUEADO
6	PROCESADO
7	TERMINADO
\.


--
-- Data for Name: etapas; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.etapas (id_etapa, eta_des) FROM stdin;
\.


--
-- Data for Name: factura; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.factura (id_factura, nro_factura, id_timbrado, fecha, intervalo, cantcuota, id_usu, tipo, monto, id_estado, id_presupuesto, id_cliente, id_sucursal) FROM stdin;
1	1	1	2019-11-26	1	1	1	Contado	250000	2	1	1	1
\.


--
-- Data for Name: factura_compra; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.factura_compra (id_compra, cantcuota, nrofactura, intervalo, fecha, tipo, timbprov, vencimiento, id_proveedor, id_usu, id_estado, id_ord_compra, id_sucursal) FROM stdin;
1	1	001-001-0005626	1	2019-11-16	Contado	2365629252623	2020-02-22	1	1	6	1	1
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: formapago; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.formapago (id_forma, for_nombre) FROM stdin;
1	Efectivo
2	Tarjeta de Credito
3	Tarjeta de Debito
4	Cheque
5	Transferencia
\.


--
-- Data for Name: funcionario; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.funcionario (id_funcionario, fun_nombre, fun_apellido, fun_telefono, fun_fecha_nacimieto, fun_direccion, id_cargo, id_ciudad, fun_ci) FROM stdin;
1	Miguel	Villalba	972249348	1991-05-01	Avda. Moides Bertoni	1	1	5222465
2	Leon	Villalba	982563236	1982-06-01	PratGil	2	1	345346
\.


--
-- Data for Name: garantia; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.garantia (id_garantia, id_estado, fecha, id_recepcion, id_sucursal, id_usu, id_motgar, aall_car, otro_taller, costo) FROM stdin;
\.


--
-- Data for Name: gest_material; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.gest_material (id_gmaterial, id_usu, fecha_hora, id_funcionario, id_estado, id_ordtrab, id_recepcion) FROM stdin;
\.


--
-- Data for Name: grupo; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.grupo (id_grupo, gru_nombre) FROM stdin;
1	ROOT
2	Gerente General
3	Jefe de Compras
4	Encagado de Compras
5	Jefe de Taller
6	Recepcionista
7	Supervisor de Caja
8	Cajero
\.


--
-- Data for Name: impuesto; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.impuesto (id_impuesto, imp_des) FROM stdin;
1	Gravada 5%
2	Gravada 10%
3	Exenta
\.


--
-- Data for Name: iva_compra; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.iva_compra (id_numero, id_compra, fecha, tipo, numero, importe_total, imp_siniva, iva10, imp_siva, iva5, gravados_exentos) FROM stdin;
\.


--
-- Data for Name: iva_venta; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.iva_venta (id_num, id_factura, fecha, tipo, numero, importe_total, imp_siniva, iva10, imp_iva, iva5) FROM stdin;
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: marca; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.marca (id_marca, mar_des) FROM stdin;
1	TOYOTA
2	NISSAN
3	MITSUBISHI
4	KIA
5	HYUNDAI
6	DAIHATSU
7	MERCEDES-BENZ
8	AUDI
9	BMW
10	ISUZU
11	MAHINDRA
12	DODGE
13	CHEVROLET
14	FORD
15	PEUGEOT
16	RENAULT
17	HONDA
18	VOLKSWAGEN
19	CHERY
20	ALFA ROMEO
21	SUZUKI
22	DAEWOO
23	DFSK
24	JEEP
25	ZNA
26	ZOTYE
27	JAC
28	MAZDA
29	CRHYSLER
30	STAR
31	SUBARU
32	FOTON
33	GREAT WALL
34	LAND ROVER
35	SSANG YONG
36	LADA
37	FIAT
38	VOLVO
39	CITRÖEN
40	OPEL
\.


--
-- Data for Name: marca_tarjeta; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.marca_tarjeta (id_martarje, tipo) FROM stdin;
1	NO APLICA
2	VISA
3	MASTERCARD
\.


--
-- Data for Name: material; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.material (id_material, descripcion, precio, id_impuesto, id_unidad) FROM stdin;
2	BARNIZ 1100	33000	2	2
3	ESTOPA COMUN	7000	2	3
4	ESTOPA SINTETICA	1000	2	3
5	MASILLA POLIESTER	75000	2	3
6	DILUYENTE POLIESTER	17500	2	2
7	THINER COMUN	9000	2	2
8	CINTA SEPARADORA	200000	2	4
9	DISCO FLAP	8000	2	1
10	DISCO DE CATE	10000	2	1
11	LIJA 1500	2700	2	1
12	LIJA 2000	2700	2	1
13	LIJA 3000	2700	2	1
14	LIJA 80	1100	2	1
15	LIJA 180	1100	2	1
16	LIJA 220	1100	2	1
17	LIJA 360	1100	2	1
18	LIJA 600	1100	2	1
19	ABRILLANTADOR	500	2	2
20	PASTA DE PULIR MAXI RUBER	20000	2	1
21	AUTO BRILLO	33000	2	1
22	GORRO P/ PULIDO	145000	2	1
23	POXIPOL	10000	2	1
1	BARNIZ 5100	38000	2	2
25	DESENGRASANTE	17000	2	2
24	LIJA 80 DISCO	3000	2	1
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
\.


--
-- Data for Name: modelo; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.modelo (id_modelo, id_marca, mod_des) FROM stdin;
1	1	Corolla
2	2	SUNNY
\.


--
-- Data for Name: modulos; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.modulos (id_modulo, modu_nombre) FROM stdin;
1	Mantenimiento y Seguridad
2	Gestion de Compras 
3	Gestion de Servicios
4	Gestion de Facturacion
5	Gestion de Informes
6	Configuraciones
7	Administrar Accesos
\.


--
-- Data for Name: motivo_ajuste; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.motivo_ajuste (id_motivoajuste, motaj_des) FROM stdin;
1	INVENTARIO INICIAL
2	DIFERENCIA DE INVENTARIO
3	ROTURA / DETERIORO
4	VENCIMIENTO
5	ROBO / FALTANTE
6	DEVOLUCION A PROVEEDOR
7	CORRECCION DE CARGA
\.


--
-- Data for Name: motivo_garantia; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.motivo_garantia (id_motgar, motg_descripcion) FROM stdin;
\.


--
-- Data for Name: nacionalidad; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.nacionalidad (id_nacionalidad, nac_des) FROM stdin;
1	PARAGUAYA
2	ARGENTINA
3	BRASILERA
4	PERUANA
5	BOLIVIANA
6	COLOMBIANA
7	ALEMANA
8	URUGUAYA
9	ITALIANA
10	AUSTRIACA
\.


--
-- Data for Name: nivel; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.nivel (id_nivel, niv_des) FROM stdin;
1	1/4
2	1/2
3	3/4
4	Lleno
\.


--
-- Data for Name: nota_creditocomp; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.nota_creditocomp (id_ncredcomp, fecha, numero, motivo, id_estado, id_compra, id_usu, id_sucursal) FROM stdin;
\.


--
-- Data for Name: nota_debitocomp; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.nota_debitocomp (id_ndebcomp, fecha, id_estado, numero, motivo, id_compra, id_usu) FROM stdin;
\.


--
-- Data for Name: ord_compra; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.ord_compra (id_ord_compra, id_estado, fecha, id_proveedor, id_pedido, id_usu, id_sucursal) FROM stdin;
1	1	2019-11-19	1	1	1	1
2	2	2019-11-25	2	12	1	1
3	2	2019-11-25	1	1	1	1
\.


--
-- Data for Name: orden_trabajo; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.orden_trabajo (id_ordtrab, id_usu, fecha, numero, id_presupuesto, id_estado, id_vehiculo, id_sucursal) FROM stdin;
1	1	2019-11-15	0	1	2	1	1
\.


--
-- Data for Name: paginas; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.paginas (id_pag, pag_direc, pag_nombre, id_modulo) FROM stdin;
28	informes_facturacion	Informes de Facturacion	5
2	ciudad	Ciudad	1
3	funcionario	Funcionario	1
4	marca	Marca	1
5	usuario	Usuarios	7
6	nacionalidad	Nacionalidad	1
8	ordencompra	Orden de Compra	2
10	remision	Nota de Remision	2
11	ajuste	Ajustes	2
12	creditocompra	Nota de Credito	2
13	debitocompra	Nota de Debito	2
14	recepcion	Recepcion	3
15	diagnostico	Diagnostico	3
16	presupuesto	Presupuesto	3
17	ordentrabajo	Orden de Trabajo	3
18	gestionmateriales	Gestionar Materiales	3
19	trabajorealizado	Trabajos Realizados	3
20	controlcalidad	Control de Calidad	3
21	garantia	Garantia	3
22	aperturacierre	Apertura/Cierre	4
23	factura	Factura	4
9	facturacompra	Factura de Compra	2
25	arqueo	Arqueo	4
24	cobros	Cobros	4
26	informes_compras	Informes de Compras	5
27	informes_servicios	Informes de Servicios	5
29	informes_referenciales	Informes de Referenciales	5
30	sucursal	Sucursal	1
31	color	Color	1
1	cargo	Cargos	1
7	pedido	Pedidos	2
32	proveedor	Proveedor	1
36	permisos	Permisos	7
34	paginas	Paginas	6
37	timbrado	Timbrado	1
38	cliente	Cliente	1
39	manual	Manual de Usuario	6
33	modulos	Modulos	6
40	vehiculo	Vehiculo	1
\.


--
-- Data for Name: pedido; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.pedido (id_pedido, fecha, id_usu, id_estado, observacion, id_sucursal) FROM stdin;
1	2019-09-13	1	2	Primer Pedido	1
2	2019-11-14	1	2	segundo pedido	1
3	2019-11-14	1	2	tercer pedido	1
4	2019-11-14	1	2	Cuarto Pedido	1
5	2019-11-14	1	2	quinto pedido	1
6	2019-11-14	1	2	sexto pedido	1
7	2019-11-14	1	2	septimo pedido	1
8	2019-11-14	1	0	etygtryg	1
9	2019-11-19	1	2	350000	1
10	2019-11-23	1	2	jhuvdv	1
11	2019-11-24	1	2	tal pedido	1
12	2019-11-25	1	2	Pedido tesis	1
13	2019-11-25	1	2		1
\.


--
-- Data for Name: permisos; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.permisos (id_grupo, id_pag, leer, insertar, editar, borrar) FROM stdin;
1	3	t	t	t	t
1	5	t	t	t	t
1	7	t	t	t	t
1	6	t	t	t	t
1	8	t	t	t	t
1	9	t	t	t	t
1	10	t	t	t	t
1	11	t	t	t	t
1	12	t	t	t	t
1	13	t	t	t	t
1	14	t	t	t	t
1	15	t	t	t	t
1	16	t	t	t	t
1	17	t	t	t	t
1	18	t	t	t	t
1	19	t	t	t	t
1	20	t	t	t	t
1	21	t	t	t	t
1	22	t	t	t	t
1	23	t	t	t	t
1	24	t	t	t	t
1	25	t	t	t	t
1	26	t	t	t	t
1	27	t	t	t	t
1	28	t	t	t	t
1	29	t	t	t	t
1	30	t	t	t	t
1	31	t	t	t	t
1	32	t	t	t	t
1	4	t	t	t	t
1	1	t	t	t	t
1	2	t	t	t	t
1	33	t	t	t	t
1	34	t	t	t	t
1	36	t	t	t	t
1	37	t	t	t	t
1	38	t	t	t	t
1	39	t	t	t	t
2	26	t	t	t	t
2	27	t	t	t	t
2	28	t	t	t	t
2	29	t	t	t	t
8	2	t	f	f	f
8	3	f	f	f	f
8	4	f	f	f	f
8	6	f	f	f	f
8	30	f	f	f	f
8	31	f	f	f	f
8	1	f	f	f	f
8	32	f	f	f	f
8	37	f	f	f	f
8	38	f	f	f	f
8	40	f	f	f	f
8	8	f	f	f	f
8	10	f	f	f	f
8	11	f	f	f	f
8	12	f	f	f	f
8	13	f	f	f	f
8	9	f	f	f	f
8	7	f	f	f	f
8	14	f	f	f	f
8	15	f	f	f	f
8	16	f	f	f	f
8	17	f	f	f	f
8	18	f	f	f	f
8	19	f	f	f	f
8	20	f	f	f	f
8	21	f	f	f	f
8	22	f	f	f	f
8	23	f	f	f	f
8	25	f	f	f	f
8	24	f	f	f	f
8	28	f	f	f	f
8	26	f	f	f	f
8	27	f	f	f	f
8	29	f	f	f	f
8	34	f	f	f	f
8	39	f	f	f	f
8	33	f	f	f	f
8	5	f	f	f	f
8	36	f	f	f	f
1	40	t	t	t	t
\.


--
-- Data for Name: piezas; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.piezas (id_piezas, pie_descripcion, id_tipvehiculo, pie_precio, id_impuesto) FROM stdin;
1	Puerta delantera derecha	1	150000	2
\.


--
-- Data for Name: presupuesto; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.presupuesto (id_presupuesto, id_diagnostico, id_cliente, id_usu, fecha, id_estado, id_sucursal) FROM stdin;
1	1	1	1	2019-11-15	2	1
\.


--
-- Data for Name: proveedor; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.proveedor (id_proveedor, prov_razon_social, prov_ruc, prov_digito, prov_direccion, prov_telefono, id_ciudad) FROM stdin;
1	Comtel	80009735	1	asuncion	9563	1
2	AutomovilSupply	3454356	2	fxhdfh	266216321	3
3	suply	80063232	0	MoisesBertoni c/pratgil	216566652	9
4	domingo	1700309	1	dfrgh	3457645	1
\.


--
-- Data for Name: recaudaciones_adepositar; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.recaudaciones_adepositar (id_recaudaciones, id_arqueo, fecha, monto, id_forma) FROM stdin;
\.


--
-- Data for Name: recepcion; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.recepcion (id_recepcion, fecha, id_cliente, id_vehiculo, id_combustible, id_nivel, kilometraje, key, gato, radio, herramientas, auxilio, extintor, tazas, balizas, eq_sonido, id_estado, id_usu, id_sucursal) FROM stdin;
1	2019-09-27	1	1	1	1	230000	t	t	t	f	f	f	t	f	t	6	1	1
2	2019-11-19	2	2	2	3	350000	t	t	t	t	t	t	t	t	t	0	1	1
3	2019-11-25	2	2	1	1	56620000	t	t	t	t	t	t	t	t	t	6	1	1
4	2019-11-25	2	2	1	1	50000	t	t	t	t	t	t	t	t	t	6	1	1
\.


--
-- Data for Name: remision; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.remision (id_remision, id_depositoorigen, id_depositodestino, fecha_transferencia, fecha_recibido, observacion, id_usu, id_estado) FROM stdin;
\.


--
-- Data for Name: seguro; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.seguro (id_seguro, seg_descripcion, seg_direccion, seg_telefono, seg_mail) FROM stdin;
1	TAJY	ALGUN LUGAR	0	ALGO@ALGO.com
2	LA CONSOLIDADA	ALGUN LUGAR	0	ALGO@ALGO.com
3	MAPFRE	ALGUN LUGAR	0	ALGO@ALGO.com
4	SANCOR SEGUROS	ALGUN LUGAR	0	ALGO@ALGO.com
5	RIOS SEGUROS	ALGUN LUGAR	0	ALGO@ALGO.com
6	ASEGURADORA DEL ESTE	ALGUN LUGAR	0	ALGO@ALGO.com
7	CENIT	ALGUN LUGAR	0	ALGO@ALGO.com
8	YACYRETA	ALGUN LUGAR	0	ALGO@ALGO.com
9	RUMBOS	ALGUN LUGAR	0	ALGO@ALGO.com
10	SEGUROS CHACO	ALGUN LUGAR	0	ALGO@ALGO.com
11	SEGURIDAD SEGUROS	ALGUN LUGAR	0	ALGO@ALGO.com
12	CENTRAL DE SEGUROS	ALGUN LUGAR	0	ALGO@ALGO.com
13	LA RURAL	ALGUN LUGAR	0	ALGO@ALGO.com
14	GARANTIA S.A.	ALGUN LUGAR	0	ALGO@ALGO.com
15	ASEGURADORA DEL SUR	ALGUN LUGAR	0	ALGO@ALGO.com
16	ASEGURADORA PY	ALGUN LUGAR	0	ALGO@ALGO.com
17	ATALAYA DE SEGUROS	ALGUN LUGAR	0	ALGO@ALGO.com
18	EL COMERCIO PY	ALGUN LUGAR	0	ALGO@ALGO.com
19	EL PRODUCTOR	ALGUN LUGAR	0	ALGO@ALGO.com
20	EL SOL DEL PARAGUAY	ALGUN LUGAR	0	ALGO@ALGO.com
21	FENIX	ALGUN LUGAR	0	ALGO@ALGO.com
22	GRUPO GENERAL	ALGUN LUGAR	0	ALGO@ALGO.com
23	IMPERIO	ALGUN LUGAR	0	ALGO@ALGO.com
24	INTERCONTINENTAL	ALGUN LUGAR	0	ALGO@ALGO.com
25	LA AGRICOLA	ALGUN LUGAR	0	ALGO@ALGO.com
26	LA INDEPENDENCIA	ALGUN LUGAR	0	ALGO@ALGO.com
27	LA MERIDIONAL PY	ALGUN LUGAR	0	ALGO@ALGO.com
28	LA PARAGUAYA	ALGUN LUGAR	0	ALGO@ALGO.com
29	PANAL	ALGUN LUGAR	0	ALGO@ALGO.com
30	PATRIA	ALGUN LUGAR	0	ALGO@ALGO.com
31	REGIONAL	ALGUN LUGAR	0	ALGO@ALGO.com
32	ROYAL	ALGUN LUGAR	0	ALGO@ALGO.com
33	SEGUROS CHACO	ALGUN LUGAR	0	ALGO@ALGO.com
34	SEGUROS GENERALES	ALGUN LUGAR	0	ALGO@ALGO.com
35	SEGUROS PATRIA	ALGUN LUGAR	0	ALGO@ALGO.com
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
PzfB7EkQVGs477FF41H14jeSufx5Q4svAtikrPCd	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJCejNUdTBpbkQ2VzlZV0xMQ1VQVVhmSEpUVnVEekRHelg5WVRtRDRVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9kYXNoYm9hcmQiLCJyb3V0ZSI6ImRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==	1789650157
wCYJLcIq6Un1pwPVstGcxhhpUOa7JEvrLpefZvLb	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJrZVFpRXhPUm5mTWhEc3R0U1REV2RabGdnNkk4RGJBaEROWkxuTk9MIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9nYXJhbnRpYSIsInJvdXRlIjoiZ2FyYW50aWEuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=	1789650389
TMG36XG4jO36vlE87b6gkIlEw5TTR2Eii9BX6c9k	\N	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJTRklxU2xlWnU0aHVqa3VmV1R5WW15SnFvZEZHVHF3U3l6a09uQ3VYIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgxMDBcL3BlZGlkbyJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgxMDBcL3BlZGlkbyIsInJvdXRlIjoicGVkaWRvLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=	1789650425
rwJL28Pac51NNh9iNDSiMoA1ESxjzsO644V73voF	\N	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJTOEQ4YmhoMnRXMUp5WVFjaVdXdXl5dVlFRTBDWEdzNlRBckw0dmpEIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgxMDBcL2ZhY3R1cmFjb21wcmEifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9mYWN0dXJhY29tcHJhIiwicm91dGUiOiJmYWN0dXJhY29tcHJhLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=	1789650425
fAh4JfehhwjumzwgEhX7j8Hmdh2MUt99c0Dvp7Ot	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJTckVtam55YURlbDdTUTM0Z1V5cTM2ME9PcFJWdDdXSmkzRzAzNkR0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9wZWRpZG9cLzk5OTk5XC9lZGl0Iiwicm91dGUiOiJwZWRpZG8uZWRpdCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==	1789650477
8g4bpAFAkvxPOxRHNkFq85E7WjewUxpD7BhQz7fz	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJxUEJoWXVzTlJNQ25xOTFuMmFIYmtYYXRhNHpYYUxnTmtFcWtxSWIyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9wZWRpZG9cL2NyZWF0ZSIsInJvdXRlIjoicGVkaWRvLmNyZWF0ZSJ9LCJfZmxhc2giOnsib2xkIjpbIl9vbGRfaW5wdXQiLCJlcnJvcnMiXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6InFQQmhZdXNOUk1DbnE5MW4yYUhia1hhdGE0elhhTGdOa0Vxa3FJYjIiLCJmZWNoYSI6IjIwMjYtMDktMTciLCJvYnNlcnZhY2lvbiI6IlNJTkRFVCIsImlkX3N1Y3Vyc2FsIjoiMSJ9LCJlcnJvcnMiOnsiZGVmYXVsdCI6eyJmb3JtYXQiOiI6bWVzc2FnZSIsIm1lc3NhZ2VzIjp7ImRldGFsbGVzIjpbInZhbGlkYXRpb24ucmVxdWlyZWQiXX19fX0=	1789650184
6c4saOI08I0Gsq1c4e6LqyV3F5twVQh0sv4c4lHZ	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJGaGcxd2JVRXpKbGtPdU9HSFdMZkh6YkJ1Q0NlVGk3ek9wdE5KNWYxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9mYWN0dXJhXC8yXC9lZGl0Iiwicm91dGUiOiJmYWN0dXJhLmVkaXQifSwiX2ZsYXNoIjp7Im9sZCI6WyJzdGF0dXMiXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJzdGF0dXMiOiJGYWN0dXJhIE5cdTAwYmEgMSBhY3R1YWxpemFkYSBjb3JyZWN0YW1lbnRlLiJ9	1789650239
5clH1jM3b0a2jWaV7jILohK2uBKzgJBXwyzpXrBx	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJBNkJCU3J3VlhJMG9RanBENDM5NjRpWWhMZkFuN29JQ3Q5eWZsYnNZIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9yZWNlcGNpb25cL2NyZWF0ZSIsInJvdXRlIjoicmVjZXBjaW9uLmNyZWF0ZSJ9LCJfZmxhc2giOnsib2xkIjpbInN0YXR1cyJdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInN0YXR1cyI6IlJlY2VwY2lvbiBOcm8uIDUgcmVnaXN0cmFkYSBjb3JyZWN0YW1lbnRlLiJ9	1789650200
n8dd6rQBdWGe5BxNIqlrwIkuTlZNG2gUYC9BaGE3	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiI4VldoSWZKSkxDOVljNlVoUmVCVHY4ZDAxSER4bmZaSFA3WWtPbVpuIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9jb250cm9sY2FsaWRhZFwvY3JlYXRlIiwicm91dGUiOiJjb250cm9sY2FsaWRhZC5jcmVhdGUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=	1789650188
D2flH3drhbn2Hv2FsMSjVOpAnQPTkIMcFZCXxTwz	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJFYmEyRU1VSUVCNmpseXhTaWdvbEJFR1JiUTd5aFExaWR6ZUlxSVFGIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9hcnF1ZW9cL2NyZWF0ZSIsInJvdXRlIjoiYXJxdWVvLmNyZWF0ZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==	1789650220
4KncEkFYZXES2hkIhmpa4Id3m9Zlu0rbkQR9eL8N	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJKb3U5NkVaN2l6Zzljd0dRMVowVzN3UWllcUdKZmJTYWdXcGVaR1JMIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9yZWNlcGNpb25cLzVcL2VkaXQiLCJyb3V0ZSI6InJlY2VwY2lvbi5lZGl0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9	1789650210
6eSsaEiDylNg2wNvurXCSmOJhOpOCRNWFpTtkwLd	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJhNzZKY3NyMjFGZ0xwbXNvU0VOSkFOd05uQ3JQRXdIOVVZMHZNSTBSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9kaWFnbm9zdGljb1wvY3JlYXRlIiwicm91dGUiOiJkaWFnbm9zdGljby5jcmVhdGUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=	1789650236
y4oRFB4DfmSPmjYpfnCCn7sqT1qPvi05dO6UJxGz	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiI1N25JVkhHQ1VicTN5U21qbHdWUUJhc25HaUYyeWVoUjE3T3drOVd2IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9hcGVydHVyYWNpZXJyZSIsInJvdXRlIjoiYXBlcnR1cmFjaWVycmUuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=	1789650252
hQtCJjqWaqk0UtKu6NBvdjezzybNQveI7Fasgl1p	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJWNWd2TTFvYWV0bG5GNzF2aWxMSnRYUkJaa1BnakowellIaGUwNjVjIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9kaWFnbm9zdGljb1wvNFwvZWRpdCIsInJvdXRlIjoiZGlhZ25vc3RpY28uZWRpdCJ9LCJfZmxhc2giOnsib2xkIjpbInN0YXR1cyJdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInN0YXR1cyI6IkRpYWdub3N0aWNvIE5yby4gNCBhY3R1YWxpemFkbyBjb3JyZWN0YW1lbnRlLiJ9	1789650257
YcbgVbjhZJnNAYTP9F5g8RhHSSNqG5IzI18oE6ob	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiIzU2JPZTlQcG8zNHphUmRuWXJISDFtODBWdmlURUJMNzBlVk9LY0lNIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9hcnF1ZW8iLCJyb3V0ZSI6ImFycXVlby5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbInN0YXR1cyJdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInN0YXR1cyI6IkFycXVlbyBlbGltaW5hZG8gY29ycmVjdGFtZW50ZS4ifQ==	1789650265
cSiaWHXlk800CTwswodStFzvzq4EhBhTnBpJby6b	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJ2SGtEV0RINmlNYUt3azN4WU5tUWJxRGNCTDBzdDFJQVZ1VWNBSnNJIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9wcmVzdXB1ZXN0b1wvMlwvZWRpdCIsInJvdXRlIjoicHJlc3VwdWVzdG8uZWRpdCJ9LCJfZmxhc2giOnsib2xkIjpbInN0YXR1cyJdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInN0YXR1cyI6IlByZXN1cHVlc3RvIE5yby4gMiBhY3R1YWxpemFkbyBjb3JyZWN0YW1lbnRlLiJ9	1789650269
InMcolHNLpyKCAObK3xOueVyXRqKLxsZGtVeRGWF	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJ0UndGR1ZuSFl1SzAxbGgxTWE1QktzVFBncWZBRXl4T3JOWUxKTnNYIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9yZWNlcGNpb24iLCJyb3V0ZSI6InJlY2VwY2lvbi5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbInN0YXR1cyJdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInN0YXR1cyI6IlJlY2VwY2lvbiBOcm8uIDUgYW51bGFkYSBjb3JyZWN0YW1lbnRlLiJ9	1789650382
qBz3aP9wd85c8CpPi6czHgUvVTwdsTThOjvO3teW	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJ4V2FIY2lYRjV4UkJ6Y0JnRThCYnlTQVFObXZ5bHB3N1VKekQwY2M5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9jb250cm9sY2FsaWRhZCIsInJvdXRlIjoiY29udHJvbGNhbGlkYWQuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=	1789650343
VW803JLXuyI7LNMuzYogSX2CGqdP1gWBPcvTedii	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJnaU9qSTU4VjRidzAyZlFEYkpMWXBGcnFXQUtkcUhLOUR6Z0NlajQ0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC90cmFiYWpvcmVhbGl6YWRvXC8xXC9lZGl0Iiwicm91dGUiOiJ0cmFiYWpvcmVhbGl6YWRvLmVkaXQifSwiX2ZsYXNoIjp7Im9sZCI6WyJzdGF0dXMiXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJzdGF0dXMiOiJUcmFiYWpvIHJlYWxpemFkbyBOcm8uIDEgYWN0dWFsaXphZG8gY29ycmVjdGFtZW50ZS4ifQ==	1789650328
cp7vyOs9zlPK08sYZ61Nl1QtlTyogRIX6QwRZEFj	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiI5TUZWTjN4bThPUU1oSkt6cW9VV0RERENCN21lUVp6WkF0QXF5NFhiIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9nZXN0aW9ubWF0ZXJpYWxlc1wvMVwvZWRpdCIsInJvdXRlIjoiZ2VzdGlvbm1hdGVyaWFsZXMuZWRpdCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==	1789650309
l5qlH9fEyoIE299QcgSMFpT91T2kTcmCFp0BdfMC	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJvMWdON3BlUXRvOVRvUkN2N1lRTlRlSXBXTlVBd09JVXVhNDV1ZE55IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9vcmRlbnRyYWJham9cL2NyZWF0ZSIsInJvdXRlIjoib3JkZW50cmFiYWpvLmNyZWF0ZSJ9LCJfZmxhc2giOnsib2xkIjpbIl9vbGRfaW5wdXQiLCJlcnJvcnMiXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Im8xZ043cGVRdG85VG9SQ3Y3WVFOVGVJcFdOVUF3T0lVdWE0NXVkTnkiLCJpZF9wcmVzdXB1ZXN0byI6Ijk5OTk5IiwiaWRfdmVoaWN1bG8iOiIxIiwibnVtZXJvIjoiMSIsImZlY2hhIjoiMjAyNi0wOS0xNyIsImlkX2VzdGFkbyI6IjIiLCJpZF9zdWN1cnNhbCI6IjEiLCJkZXRhbGxlcyI6W3siaWRfcGllemFzIjoiOTAwMSIsImlkX2RhbWFnZSI6IjEifV19LCJlcnJvcnMiOnsiZGVmYXVsdCI6eyJmb3JtYXQiOiI6bWVzc2FnZSIsIm1lc3NhZ2VzIjp7ImlkX3ByZXN1cHVlc3RvIjpbInZhbGlkYXRpb24uZXhpc3RzIl19fX19	1789650283
AEGCGVbjbBsbHHJGutBaKRAVWNorCcK97Q4VpOav	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiIzeDJDcXZaeE5MRnVqanR5aVRmQThGOEJUdHdDblBHOUZUZ2lrR3ZZIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9nZXN0aW9ubWF0ZXJpYWxlc1wvY3JlYXRlIiwicm91dGUiOiJnZXN0aW9ubWF0ZXJpYWxlcy5jcmVhdGUifSwiX2ZsYXNoIjp7Im9sZCI6WyJzdGF0dXMiXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJzdGF0dXMiOiJHZXN0aW9uIGRlIG1hdGVyaWFsZXMgTnJvLiAxIHJlZ2lzdHJhZGEgY29ycmVjdGFtZW50ZS4ifQ==	1789650296
qQECnWgGqiobI9WzG47W5vi58EO3XaN876CHgzct	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJUTjJDbjYxYXIzTnVJZ3JyQnFQYUhLTUF6cG5sUHhHczliYXUzbVdQIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9jb250cm9sY2FsaWRhZFwvY3JlYXRlIiwicm91dGUiOiJjb250cm9sY2FsaWRhZC5jcmVhdGUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=	1789650142
GBRuZcEoteXE8NIu2qmHkWQvlby0BTe25or1lxKA	\N	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJnSUJNNlhWOW50RlQ5dElRVE5Ua0RmRWxVbk1RbEJ5dGx6blBzUlIxIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgxMDBcL2FqdXN0ZSJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgxMDBcL2FqdXN0ZSIsInJvdXRlIjoiYWp1c3RlLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=	1789650425
i4hGsjhI5zCOpp8ww0bmY7GR5Pxn4DgGdprkah6s	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJ1ejJOT0tjTDlKVXBZZmxqZEUxTHVoMVh4cXBWTTdzZUk4N0QybkdCIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC90cmFiYWpvcmVhbGl6YWRvIiwicm91dGUiOiJ0cmFiYWpvcmVhbGl6YWRvLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9	1789650359
BYFyWEhI2QJQx7mUusjIMIzuWzvZGehcprF8TDgm	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiJtUDNUZlBjSno0S3VQT1VLRzdiM2xDakozeHZob1RuMm5Kc3ZHUkM3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9vcmRlbnRyYWJham9cLzFcL2VkaXQiLCJyb3V0ZSI6Im9yZGVudHJhYmFqby5lZGl0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9	1789650427
iQy6jX7bhP7MXB7y0FkwAVKW8H44D5t1adj66z8u	1	10.55.90.1	curl/8.5.0	eyJfdG9rZW4iOiI3aFhtQldpVHVaMXFINHpIc0J5Z2JrbDZiZldWem45R2NHdW43YjlYIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9mYWN0dXJhY29tcHJhXC9jcmVhdGUiLCJyb3V0ZSI6ImZhY3R1cmFjb21wcmEuY3JlYXRlIn0sIl9mbGFzaCI6eyJvbGQiOlsic3RhdHVzIl0sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwic3RhdHVzIjoiRmFjdHVyYSBkZSBjb21wcmEgTnJvLiBURVNULTAwMSBhbnVsYWRhIGNvcnJlY3RhbWVudGUuIn0=	1789652084
MyZOwD49oSI31x8nAvlz0RATeudXiuthkHfxuP70	1	10.55.90.1	Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36	eyJfdG9rZW4iOiJEZzlhYncwTm9uS1ZUY1ZyUzNhekxMSUVRZEx2WW55RkxCV2ZHaGExIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MTAwXC9wZXJtaXNvcz9pZF9ncnVwbz00Iiwicm91dGUiOiJwZXJtaXNvcy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInVybCI6W10sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==	1789652405
\.


--
-- Data for Name: stock; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.stock (id_material, id_deposito, cantidad) FROM stdin;
\.


--
-- Data for Name: sucursal; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.sucursal (id_sucursal, suc_des, suc_telefono, suc_direccion, suc_mail) FROM stdin;
2	SUC. ITAUGUA	0984280298	RUTA 2 KM. 29 1/2	itaugua@aallcar.com
1	CASA CENTRAL	021512368	HIPOLITO SANCHEZ QUELL 222 C/ CARIOS	aall@car.com
3	SUC. LUQUE	021642496	MOMPOX C/ DORA GOMEZ BUENO DE ACUÑA	luque@aallcar.com
4	SUC. CDE	061576390	AVDA. SAN JOSE KM. 6 1/2	cde@aallcar.com
\.


--
-- Data for Name: tarjetas; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.tarjetas (id_tarjetas, tar_des, id_martarje) FROM stdin;
1	NO APLICA	1
2	VISA Credito	2
3	MASTERCARD Credito	3
\.


--
-- Data for Name: timbrado; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.timbrado (id_timbrado, tim_numero, tim_fechainicio, tim_fechavecimiento, tim_inicio, tim_ultimo, tim_actual, tim_ruc, id_tipo) FROM stdin;
2	4564356456	2019-11-14	2019-11-29	001	100	0	\N	\N
1	12346522662	2019-11-14	2020-04-15	001	100	0	80075662-2	\N
3	123	2019-11-22	2020-02-28	0213	500	0	\N	\N
\.


--
-- Data for Name: tipo_documento; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.tipo_documento (id_tipo, tipo_des) FROM stdin;
1	Factura
2	Recibo
\.


--
-- Data for Name: tipo_vehiculo; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.tipo_vehiculo (id_tipvehiculo, tipo_des) FROM stdin;
1	SEDAN
2	HATCHBACK
3	FAMILIAR
4	FULGON DE CARGA
5	FULGON DE PASAJEROS
6	CABINA SIMPLE
7	DOBLE CABINA
8	CABINA PLUS
9	CAMIONETA
\.


--
-- Data for Name: trabajos_realizados; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.trabajos_realizados (id_trabreal, numero, id_usu, id_ordtrab, observacion, id_estado, id_sucursal) FROM stdin;
\.


--
-- Data for Name: unidad_medida; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.unidad_medida (id_unidad, un_des, abr) FROM stdin;
1	UNIDAD	UND
2	LITRO	LTS
3	KGRAMO	KGR
4	METRO	MTR
\.


--
-- Data for Name: usuario; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.usuario (id_usu, usu_nick, usu_clave, id_funcionario, id_grupo, id_sucursal, id_estado) FROM stdin;
2	LION	202cb962ac59075b964b07152d234b70	2	2	2	1
1	MAVC	$2y$12$VSUcPcQ6mpos9RsOoExcz.cNhe75zM738z9AOjhqcbV/wUsoutw/K	1	1	1	1
\.


--
-- Data for Name: vehiculo; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.vehiculo (id_vehiculo, id_color, veh_amo, veh_chapa, veh_chasis, id_seguro, id_modelo, id_marca, id_tipvehiculo) FROM stdin;
1	1	2005	ASD-558	621228126	1	1	1	1
2	2	2004	AJK-623	992135123	3	2	2	1
\.


--
-- Name: ajuste_id_ajuste_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.ajuste_id_ajuste_seq', 3, true);


--
-- Name: aperturacierrecaja_id_apcica_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.aperturacierrecaja_id_apcica_seq', 1, true);


--
-- Name: arqueo_id_arqueo_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.arqueo_id_arqueo_seq', 1, false);


--
-- Name: banco_id_banco_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.banco_id_banco_seq', 2, true);


--
-- Name: barrio_id_barrio_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.barrio_id_barrio_seq', 2, false);


--
-- Name: caja_id_caja_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.caja_id_caja_seq', 4, false);


--
-- Name: cargo_id_cargo_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.cargo_id_cargo_seq', 9, true);


--
-- Name: ciudad_id_ciudad_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.ciudad_id_ciudad_seq', 21, true);


--
-- Name: cliente_id_cliente_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.cliente_id_cliente_seq', 4, true);


--
-- Name: cobros_id_cobros_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.cobros_id_cobros_seq', 1, false);


--
-- Name: color_id_color_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.color_id_color_seq', 18, true);


--
-- Name: combustible_id_combustible_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.combustible_id_combustible_seq', 3, false);


--
-- Name: control_calidad_id_ccalidad_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.control_calidad_id_ccalidad_seq', 1, true);


--
-- Name: cuentas_acobrar_id_ctacobrar_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.cuentas_acobrar_id_ctacobrar_seq', 1, false);


--
-- Name: damage_id_damage_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.damage_id_damage_seq', 5, false);


--
-- Name: denominacion_id_deno_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.denominacion_id_deno_seq', 10, true);


--
-- Name: deposito_id_deposito_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.deposito_id_deposito_seq', 4, true);


--
-- Name: diagnostico_id_diagnostico_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.diagnostico_id_diagnostico_seq', 4, true);


--
-- Name: estado_id_estado_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.estado_id_estado_seq', 8, false);


--
-- Name: etapas_id_etapa_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.etapas_id_etapa_seq', 1, false);


--
-- Name: factura_compra_id_compra_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.factura_compra_id_compra_seq', 3, true);


--
-- Name: factura_id_factura_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.factura_id_factura_seq', 1, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: formapago_id_forma_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.formapago_id_forma_seq', 5, true);


--
-- Name: funcionario_id_funcionario_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.funcionario_id_funcionario_seq', 4, true);


--
-- Name: garantia_id_garantia_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.garantia_id_garantia_seq', 1, true);


--
-- Name: gest_material_id_gmaterial_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.gest_material_id_gmaterial_seq', 1, true);


--
-- Name: grupo_id_grupo_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.grupo_id_grupo_seq', 9, false);


--
-- Name: impuesto_id_impuesto_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.impuesto_id_impuesto_seq', 4, false);


--
-- Name: iva_compra_id_numero_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.iva_compra_id_numero_seq', 3, true);


--
-- Name: iva_venta_id_num_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.iva_venta_id_num_seq', 1, false);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: marca_id_marca_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.marca_id_marca_seq', 41, true);


--
-- Name: marca_tarjeta_id_martarje_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.marca_tarjeta_id_martarje_seq', 3, true);


--
-- Name: material_id_material_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.material_id_material_seq', 26, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 3, true);


--
-- Name: modulos_id_modulo_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.modulos_id_modulo_seq', 8, true);


--
-- Name: motivo_ajuste_id_motivoajuste_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.motivo_ajuste_id_motivoajuste_seq', 7, true);


--
-- Name: motivo_garantia_id_motgar_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.motivo_garantia_id_motgar_seq', 1, false);


--
-- Name: nacionalidad_id_nacionalidad_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.nacionalidad_id_nacionalidad_seq', 11, true);


--
-- Name: nivel_id_nivel_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.nivel_id_nivel_seq', 5, false);


--
-- Name: nota_creditocomp_id_ncredcomp_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.nota_creditocomp_id_ncredcomp_seq', 1, true);


--
-- Name: nota_debitocomp_id_ndebcomp_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.nota_debitocomp_id_ndebcomp_seq', 1, true);


--
-- Name: ord_compra_id_ord_compra_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.ord_compra_id_ord_compra_seq', 4, true);


--
-- Name: orden_trabajo_id_ordtrab_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.orden_trabajo_id_ordtrab_seq', 2, true);


--
-- Name: paginas_id_pag_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.paginas_id_pag_seq', 41, true);


--
-- Name: pedido_id_pedido_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.pedido_id_pedido_seq', 14, true);


--
-- Name: piezas_id_piezas_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.piezas_id_piezas_seq', 2, false);


--
-- Name: presupuesto_id_presupuesto_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.presupuesto_id_presupuesto_seq', 2, true);


--
-- Name: proveedor_id_proveedor_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.proveedor_id_proveedor_seq', 5, true);


--
-- Name: recaudaciones_adepositar_id_recaudaciones_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.recaudaciones_adepositar_id_recaudaciones_seq', 1, false);


--
-- Name: recepcion_id_recepcion_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.recepcion_id_recepcion_seq', 5, true);


--
-- Name: remision_id_remision_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.remision_id_remision_seq', 1, true);


--
-- Name: seguro_id_seguro_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.seguro_id_seguro_seq', 36, false);


--
-- Name: sucursal_id_sucursal_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.sucursal_id_sucursal_seq', 5, true);


--
-- Name: tarjetas_id_tarjetas_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.tarjetas_id_tarjetas_seq', 3, true);


--
-- Name: timbrado_id_timbrado_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.timbrado_id_timbrado_seq', 4, true);


--
-- Name: tipo_documento_id_tipo_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.tipo_documento_id_tipo_seq', 3, false);


--
-- Name: tipo_vehiculo_id_tipvehiculo_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.tipo_vehiculo_id_tipvehiculo_seq', 10, false);


--
-- Name: trabajos_realizados_id_trabreal_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.trabajos_realizados_id_trabreal_seq', 1, true);


--
-- Name: unidad_medida_id_unidad_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.unidad_medida_id_unidad_seq', 5, false);


--
-- Name: usuario_id_usu_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.usuario_id_usu_seq', 3, true);


--
-- Name: vehiculo_id_vehiculo_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.vehiculo_id_vehiculo_seq', 3, false);


--
-- Name: ajuste ajuste_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ajuste
    ADD CONSTRAINT ajuste_pk PRIMARY KEY (id_ajuste);


--
-- Name: aperturacierrecaja aperturacierrecaja_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.aperturacierrecaja
    ADD CONSTRAINT aperturacierrecaja_pk PRIMARY KEY (id_apcica);


--
-- Name: arqueo arqueo_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.arqueo
    ADD CONSTRAINT arqueo_pk PRIMARY KEY (id_arqueo);


--
-- Name: banco banco_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.banco
    ADD CONSTRAINT banco_pk PRIMARY KEY (id_banco);


--
-- Name: barrio barrio_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.barrio
    ADD CONSTRAINT barrio_pk PRIMARY KEY (id_barrio);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: caja caja_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.caja
    ADD CONSTRAINT caja_pk PRIMARY KEY (id_caja);


--
-- Name: cargo cargo_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cargo
    ADD CONSTRAINT cargo_pk PRIMARY KEY (id_cargo);


--
-- Name: ciudad ciudad_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ciudad
    ADD CONSTRAINT ciudad_pk PRIMARY KEY (id_ciudad);


--
-- Name: cliente cliente_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cliente
    ADD CONSTRAINT cliente_pk PRIMARY KEY (id_cliente);


--
-- Name: cobros cobros_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cobros
    ADD CONSTRAINT cobros_pk PRIMARY KEY (id_cobros);


--
-- Name: color color_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.color
    ADD CONSTRAINT color_pk PRIMARY KEY (id_color);


--
-- Name: combustible combustible_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.combustible
    ADD CONSTRAINT combustible_pk PRIMARY KEY (id_combustible);


--
-- Name: control_calidad control_calidad_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.control_calidad
    ADD CONSTRAINT control_calidad_pk PRIMARY KEY (id_ccalidad);


--
-- Name: cuentas_acobrar cuentas_acobrar_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cuentas_acobrar
    ADD CONSTRAINT cuentas_acobrar_pk PRIMARY KEY (id_ctacobrar);


--
-- Name: cuentas_apagar cuentas_apagar_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cuentas_apagar
    ADD CONSTRAINT cuentas_apagar_pk PRIMARY KEY (id_ctapagar, id_compra);


--
-- Name: damage damage_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.damage
    ADD CONSTRAINT damage_pk PRIMARY KEY (id_damage);


--
-- Name: denominacion denominacion_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.denominacion
    ADD CONSTRAINT denominacion_pk PRIMARY KEY (id_deno);


--
-- Name: deposito deposito_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.deposito
    ADD CONSTRAINT deposito_pk PRIMARY KEY (id_deposito);


--
-- Name: det_modelo det_modelo_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.det_modelo
    ADD CONSTRAINT det_modelo_pk PRIMARY KEY (id_modelo, id_marca, id_tipvehiculo);


--
-- Name: det_prep_pza det_prep_pza_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.det_prep_pza
    ADD CONSTRAINT det_prep_pza_pk PRIMARY KEY (id_presupuesto, id_piezas);


--
-- Name: detalle_ajuste detalle_ajuste_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ajuste
    ADD CONSTRAINT detalle_ajuste_pk PRIMARY KEY (id_ajuste, id_material, id_deposito);


--
-- Name: detalle_ccalidad detalle_ccalidad_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ccalidad
    ADD CONSTRAINT detalle_ccalidad_pk PRIMARY KEY (id_ccalidad, id_etapa);


--
-- Name: detalle_compra detalle_compra_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_compra
    ADD CONSTRAINT detalle_compra_pk PRIMARY KEY (id_compra, id_material);


--
-- Name: detalle_diagnostico detalle_diagnostico_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_diagnostico
    ADD CONSTRAINT detalle_diagnostico_pk PRIMARY KEY (id_diagnostico, id_piezas);


--
-- Name: detalle_factura detalle_factura_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_factura
    ADD CONSTRAINT detalle_factura_pk PRIMARY KEY (id_factura, id_piezas);


--
-- Name: detalle_gmat detalle_gmat_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_gmat
    ADD CONSTRAINT detalle_gmat_pk PRIMARY KEY (id_gmaterial, id_material, id_deposito);


--
-- Name: detalle_ncreditocomp detalle_ncreditocomp_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ncreditocomp
    ADD CONSTRAINT detalle_ncreditocomp_pk PRIMARY KEY (id_ncredcomp, id_material, id_deposito);


--
-- Name: detalle_ndebitocomp detalle_ndebitocomp_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ndebitocomp
    ADD CONSTRAINT detalle_ndebitocomp_pk PRIMARY KEY (id_ndebcomp, id_material, id_deposito);


--
-- Name: detalle_ord_compra detalle_ord_compra_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ord_compra
    ADD CONSTRAINT detalle_ord_compra_pk PRIMARY KEY (id_ord_compra, id_material);


--
-- Name: detalle_ord_piezas detalle_ord_piezas_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ord_piezas
    ADD CONSTRAINT detalle_ord_piezas_pk PRIMARY KEY (id_ordtrab, id_piezas);


--
-- Name: detalle_pedido detalle_pedido_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_pedido
    ADD CONSTRAINT detalle_pedido_pk PRIMARY KEY (id_pedido, id_material);


--
-- Name: detalle_remision detalle_remision_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_remision
    ADD CONSTRAINT detalle_remision_pk PRIMARY KEY (id_remision, id_material);


--
-- Name: detalle_trab_real detalle_trab_real_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_trab_real
    ADD CONSTRAINT detalle_trab_real_pk PRIMARY KEY (id_trabreal, id_piezas);


--
-- Name: diagnostico diagnostico_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.diagnostico
    ADD CONSTRAINT diagnostico_pk PRIMARY KEY (id_diagnostico);


--
-- Name: estado estado_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.estado
    ADD CONSTRAINT estado_pk PRIMARY KEY (id_estado);


--
-- Name: etapas etapas_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.etapas
    ADD CONSTRAINT etapas_pk PRIMARY KEY (id_etapa);


--
-- Name: factura_compra factura_compra_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura_compra
    ADD CONSTRAINT factura_compra_pk PRIMARY KEY (id_compra);


--
-- Name: factura factura_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura
    ADD CONSTRAINT factura_pk PRIMARY KEY (id_factura);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: formapago formapago_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.formapago
    ADD CONSTRAINT formapago_pk PRIMARY KEY (id_forma);


--
-- Name: funcionario funcionario_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.funcionario
    ADD CONSTRAINT funcionario_pk PRIMARY KEY (id_funcionario);


--
-- Name: garantia garantia_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.garantia
    ADD CONSTRAINT garantia_pk PRIMARY KEY (id_garantia);


--
-- Name: gest_material gest_material_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gest_material
    ADD CONSTRAINT gest_material_pk PRIMARY KEY (id_gmaterial);


--
-- Name: grupo grupo_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.grupo
    ADD CONSTRAINT grupo_pk PRIMARY KEY (id_grupo);


--
-- Name: impuesto impuesto_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.impuesto
    ADD CONSTRAINT impuesto_pk PRIMARY KEY (id_impuesto);


--
-- Name: iva_compra iva_compra_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.iva_compra
    ADD CONSTRAINT iva_compra_pk PRIMARY KEY (id_numero);


--
-- Name: iva_venta iva_venta_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.iva_venta
    ADD CONSTRAINT iva_venta_pk PRIMARY KEY (id_num);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: marca marca_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.marca
    ADD CONSTRAINT marca_pk PRIMARY KEY (id_marca);


--
-- Name: marca_tarjeta marca_tarjeta_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.marca_tarjeta
    ADD CONSTRAINT marca_tarjeta_pk PRIMARY KEY (id_martarje);


--
-- Name: material material_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.material
    ADD CONSTRAINT material_pk PRIMARY KEY (id_material);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: modelo modelo_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.modelo
    ADD CONSTRAINT modelo_pk PRIMARY KEY (id_modelo, id_marca);


--
-- Name: modulos modulos_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.modulos
    ADD CONSTRAINT modulos_pk PRIMARY KEY (id_modulo);


--
-- Name: motivo_ajuste motivo_ajuste_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.motivo_ajuste
    ADD CONSTRAINT motivo_ajuste_pk PRIMARY KEY (id_motivoajuste);


--
-- Name: motivo_garantia motivo_garantia_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.motivo_garantia
    ADD CONSTRAINT motivo_garantia_pk PRIMARY KEY (id_motgar);


--
-- Name: nacionalidad nacionalidad_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nacionalidad
    ADD CONSTRAINT nacionalidad_pk PRIMARY KEY (id_nacionalidad);


--
-- Name: nivel nivel_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nivel
    ADD CONSTRAINT nivel_pk PRIMARY KEY (id_nivel);


--
-- Name: nota_creditocomp nota_creditocomp_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nota_creditocomp
    ADD CONSTRAINT nota_creditocomp_pk PRIMARY KEY (id_ncredcomp);


--
-- Name: nota_debitocomp nota_debitocomp_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nota_debitocomp
    ADD CONSTRAINT nota_debitocomp_pk PRIMARY KEY (id_ndebcomp);


--
-- Name: ord_compra ord_compra_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ord_compra
    ADD CONSTRAINT ord_compra_pk PRIMARY KEY (id_ord_compra);


--
-- Name: orden_trabajo orden_trabajo_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orden_trabajo
    ADD CONSTRAINT orden_trabajo_pk PRIMARY KEY (id_ordtrab);


--
-- Name: paginas paginas_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.paginas
    ADD CONSTRAINT paginas_pk PRIMARY KEY (id_pag);


--
-- Name: pedido pedido_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pedido
    ADD CONSTRAINT pedido_pk PRIMARY KEY (id_pedido);


--
-- Name: permisos permisos_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.permisos
    ADD CONSTRAINT permisos_pk PRIMARY KEY (id_grupo, id_pag);


--
-- Name: piezas piezas_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.piezas
    ADD CONSTRAINT piezas_pk PRIMARY KEY (id_piezas);


--
-- Name: presupuesto presupuesto_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.presupuesto
    ADD CONSTRAINT presupuesto_pk PRIMARY KEY (id_presupuesto);


--
-- Name: proveedor proveedor_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.proveedor
    ADD CONSTRAINT proveedor_pk PRIMARY KEY (id_proveedor);


--
-- Name: recaudaciones_adepositar recaudaciones_adepositar_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recaudaciones_adepositar
    ADD CONSTRAINT recaudaciones_adepositar_pk PRIMARY KEY (id_recaudaciones);


--
-- Name: recepcion recepcion_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recepcion
    ADD CONSTRAINT recepcion_pk PRIMARY KEY (id_recepcion);


--
-- Name: remision remision_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.remision
    ADD CONSTRAINT remision_pk PRIMARY KEY (id_remision);


--
-- Name: seguro seguro_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.seguro
    ADD CONSTRAINT seguro_pk PRIMARY KEY (id_seguro);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: stock stock_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock
    ADD CONSTRAINT stock_pk PRIMARY KEY (id_material, id_deposito);


--
-- Name: sucursal sucursal_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sucursal
    ADD CONSTRAINT sucursal_pk PRIMARY KEY (id_sucursal);


--
-- Name: tarjetas tarjetas_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tarjetas
    ADD CONSTRAINT tarjetas_pk PRIMARY KEY (id_tarjetas);


--
-- Name: timbrado timbrado_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.timbrado
    ADD CONSTRAINT timbrado_pk PRIMARY KEY (id_timbrado);


--
-- Name: tipo_documento tipo_documento_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tipo_documento
    ADD CONSTRAINT tipo_documento_pkey PRIMARY KEY (id_tipo);


--
-- Name: tipo_vehiculo tipo_vehiculo_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tipo_vehiculo
    ADD CONSTRAINT tipo_vehiculo_pk PRIMARY KEY (id_tipvehiculo);


--
-- Name: trabajos_realizados trabajos_realizados_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.trabajos_realizados
    ADD CONSTRAINT trabajos_realizados_pk PRIMARY KEY (id_trabreal);


--
-- Name: unidad_medida unidad_medida_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.unidad_medida
    ADD CONSTRAINT unidad_medida_pk PRIMARY KEY (id_unidad);


--
-- Name: usuario usuario_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuario
    ADD CONSTRAINT usuario_pk PRIMARY KEY (id_usu);


--
-- Name: vehiculo vehiculo_pk; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vehiculo
    ADD CONSTRAINT vehiculo_pk PRIMARY KEY (id_vehiculo);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: failed_jobs_connection_queue_failed_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX failed_jobs_connection_queue_failed_at_index ON public.failed_jobs USING btree (connection, queue, failed_at);


--
-- Name: idx_ajuste_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_ajuste_id_estado ON public.ajuste USING btree (id_estado);


--
-- Name: idx_ajuste_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_ajuste_id_sucursal ON public.ajuste USING btree (id_sucursal);


--
-- Name: idx_ajuste_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_ajuste_id_usu ON public.ajuste USING btree (id_usu);


--
-- Name: idx_aperturacierrecaja_id_caja; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_aperturacierrecaja_id_caja ON public.aperturacierrecaja USING btree (id_caja);


--
-- Name: idx_aperturacierrecaja_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_aperturacierrecaja_id_estado ON public.aperturacierrecaja USING btree (id_estado);


--
-- Name: idx_aperturacierrecaja_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_aperturacierrecaja_id_sucursal ON public.aperturacierrecaja USING btree (id_sucursal);


--
-- Name: idx_aperturacierrecaja_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_aperturacierrecaja_id_usu ON public.aperturacierrecaja USING btree (id_usu);


--
-- Name: idx_arqueo_id_apcica; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_arqueo_id_apcica ON public.arqueo USING btree (id_apcica);


--
-- Name: idx_arqueo_id_deno; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_arqueo_id_deno ON public.arqueo USING btree (id_deno);


--
-- Name: idx_arqueo_id_forma; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_arqueo_id_forma ON public.arqueo USING btree (id_forma);


--
-- Name: idx_barrio_id_ciudad; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_barrio_id_ciudad ON public.barrio USING btree (id_ciudad);


--
-- Name: idx_cliente_id_barrio; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_cliente_id_barrio ON public.cliente USING btree (id_barrio);


--
-- Name: idx_cliente_id_ciudad; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_cliente_id_ciudad ON public.cliente USING btree (id_ciudad);


--
-- Name: idx_cliente_id_nacionalidad; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_cliente_id_nacionalidad ON public.cliente USING btree (id_nacionalidad);


--
-- Name: idx_cobros_id_apcica; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_cobros_id_apcica ON public.cobros USING btree (id_apcica);


--
-- Name: idx_cobros_id_banco; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_cobros_id_banco ON public.cobros USING btree (id_banco);


--
-- Name: idx_cobros_id_ctacobrar; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_cobros_id_ctacobrar ON public.cobros USING btree (id_ctacobrar);


--
-- Name: idx_cobros_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_cobros_id_estado ON public.cobros USING btree (id_estado);


--
-- Name: idx_cobros_id_forma; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_cobros_id_forma ON public.cobros USING btree (id_forma);


--
-- Name: idx_cobros_id_tarjetas; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_cobros_id_tarjetas ON public.cobros USING btree (id_tarjetas);


--
-- Name: idx_cobros_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_cobros_id_usu ON public.cobros USING btree (id_usu);


--
-- Name: idx_control_calidad_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_control_calidad_id_estado ON public.control_calidad USING btree (id_estado);


--
-- Name: idx_control_calidad_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_control_calidad_id_sucursal ON public.control_calidad USING btree (id_sucursal);


--
-- Name: idx_control_calidad_id_trabreal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_control_calidad_id_trabreal ON public.control_calidad USING btree (id_trabreal);


--
-- Name: idx_control_calidad_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_control_calidad_id_usu ON public.control_calidad USING btree (id_usu);


--
-- Name: idx_cuentas_acobrar_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_cuentas_acobrar_id_estado ON public.cuentas_acobrar USING btree (id_estado);


--
-- Name: idx_cuentas_acobrar_id_factura; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_cuentas_acobrar_id_factura ON public.cuentas_acobrar USING btree (id_factura);


--
-- Name: idx_cuentas_apagar_id_compra; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_cuentas_apagar_id_compra ON public.cuentas_apagar USING btree (id_compra);


--
-- Name: idx_deposito_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_deposito_id_sucursal ON public.deposito USING btree (id_sucursal);


--
-- Name: idx_det_modelo_id_marca; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_det_modelo_id_marca ON public.det_modelo USING btree (id_marca);


--
-- Name: idx_det_modelo_id_tipvehiculo; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_det_modelo_id_tipvehiculo ON public.det_modelo USING btree (id_tipvehiculo);


--
-- Name: idx_det_prep_pza_id_damage; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_det_prep_pza_id_damage ON public.det_prep_pza USING btree (id_damage);


--
-- Name: idx_det_prep_pza_id_piezas; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_det_prep_pza_id_piezas ON public.det_prep_pza USING btree (id_piezas);


--
-- Name: idx_detalle_ajuste_id_deposito; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_ajuste_id_deposito ON public.detalle_ajuste USING btree (id_deposito);


--
-- Name: idx_detalle_ajuste_id_material; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_ajuste_id_material ON public.detalle_ajuste USING btree (id_material);


--
-- Name: idx_detalle_ajuste_id_motivoajuste; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_ajuste_id_motivoajuste ON public.detalle_ajuste USING btree (id_motivoajuste);


--
-- Name: idx_detalle_ccalidad_id_etapa; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_ccalidad_id_etapa ON public.detalle_ccalidad USING btree (id_etapa);


--
-- Name: idx_detalle_compra_id_material; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_compra_id_material ON public.detalle_compra USING btree (id_material);


--
-- Name: idx_detalle_diagnostico_id_damage; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_diagnostico_id_damage ON public.detalle_diagnostico USING btree (id_damage);


--
-- Name: idx_detalle_diagnostico_id_piezas; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_diagnostico_id_piezas ON public.detalle_diagnostico USING btree (id_piezas);


--
-- Name: idx_detalle_factura_id_piezas; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_factura_id_piezas ON public.detalle_factura USING btree (id_piezas);


--
-- Name: idx_detalle_gmat_id_deposito; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_gmat_id_deposito ON public.detalle_gmat USING btree (id_deposito);


--
-- Name: idx_detalle_gmat_id_material; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_gmat_id_material ON public.detalle_gmat USING btree (id_material);


--
-- Name: idx_detalle_ncreditocomp_id_deposito; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_ncreditocomp_id_deposito ON public.detalle_ncreditocomp USING btree (id_deposito);


--
-- Name: idx_detalle_ncreditocomp_id_material; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_ncreditocomp_id_material ON public.detalle_ncreditocomp USING btree (id_material);


--
-- Name: idx_detalle_ndebitocomp_id_deposito; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_ndebitocomp_id_deposito ON public.detalle_ndebitocomp USING btree (id_deposito);


--
-- Name: idx_detalle_ndebitocomp_id_material; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_ndebitocomp_id_material ON public.detalle_ndebitocomp USING btree (id_material);


--
-- Name: idx_detalle_ord_compra_id_material; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_ord_compra_id_material ON public.detalle_ord_compra USING btree (id_material);


--
-- Name: idx_detalle_ord_piezas_id_damage; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_ord_piezas_id_damage ON public.detalle_ord_piezas USING btree (id_damage);


--
-- Name: idx_detalle_ord_piezas_id_piezas; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_ord_piezas_id_piezas ON public.detalle_ord_piezas USING btree (id_piezas);


--
-- Name: idx_detalle_pedido_id_material; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_pedido_id_material ON public.detalle_pedido USING btree (id_material);


--
-- Name: idx_detalle_remision_id_material; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_remision_id_material ON public.detalle_remision USING btree (id_material);


--
-- Name: idx_detalle_trab_real_id_funcionario; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_trab_real_id_funcionario ON public.detalle_trab_real USING btree (id_funcionario);


--
-- Name: idx_detalle_trab_real_id_piezas; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_detalle_trab_real_id_piezas ON public.detalle_trab_real USING btree (id_piezas);


--
-- Name: idx_diagnostico_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_diagnostico_id_estado ON public.diagnostico USING btree (id_estado);


--
-- Name: idx_diagnostico_id_recepcion; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_diagnostico_id_recepcion ON public.diagnostico USING btree (id_recepcion);


--
-- Name: idx_diagnostico_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_diagnostico_id_sucursal ON public.diagnostico USING btree (id_sucursal);


--
-- Name: idx_diagnostico_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_diagnostico_id_usu ON public.diagnostico USING btree (id_usu);


--
-- Name: idx_factura_compra_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_factura_compra_id_estado ON public.factura_compra USING btree (id_estado);


--
-- Name: idx_factura_compra_id_ord_compra; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_factura_compra_id_ord_compra ON public.factura_compra USING btree (id_ord_compra);


--
-- Name: idx_factura_compra_id_proveedor; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_factura_compra_id_proveedor ON public.factura_compra USING btree (id_proveedor);


--
-- Name: idx_factura_compra_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_factura_compra_id_sucursal ON public.factura_compra USING btree (id_sucursal);


--
-- Name: idx_factura_compra_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_factura_compra_id_usu ON public.factura_compra USING btree (id_usu);


--
-- Name: idx_factura_id_cliente; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_factura_id_cliente ON public.factura USING btree (id_cliente);


--
-- Name: idx_factura_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_factura_id_estado ON public.factura USING btree (id_estado);


--
-- Name: idx_factura_id_presupuesto; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_factura_id_presupuesto ON public.factura USING btree (id_presupuesto);


--
-- Name: idx_factura_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_factura_id_sucursal ON public.factura USING btree (id_sucursal);


--
-- Name: idx_factura_id_timbrado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_factura_id_timbrado ON public.factura USING btree (id_timbrado);


--
-- Name: idx_factura_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_factura_id_usu ON public.factura USING btree (id_usu);


--
-- Name: idx_funcionario_id_cargo; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_funcionario_id_cargo ON public.funcionario USING btree (id_cargo);


--
-- Name: idx_funcionario_id_ciudad; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_funcionario_id_ciudad ON public.funcionario USING btree (id_ciudad);


--
-- Name: idx_garantia_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_garantia_id_estado ON public.garantia USING btree (id_estado);


--
-- Name: idx_garantia_id_motgar; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_garantia_id_motgar ON public.garantia USING btree (id_motgar);


--
-- Name: idx_garantia_id_recepcion; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_garantia_id_recepcion ON public.garantia USING btree (id_recepcion);


--
-- Name: idx_garantia_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_garantia_id_sucursal ON public.garantia USING btree (id_sucursal);


--
-- Name: idx_garantia_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_garantia_id_usu ON public.garantia USING btree (id_usu);


--
-- Name: idx_gest_material_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_gest_material_id_estado ON public.gest_material USING btree (id_estado);


--
-- Name: idx_gest_material_id_funcionario; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_gest_material_id_funcionario ON public.gest_material USING btree (id_funcionario);


--
-- Name: idx_gest_material_id_ordtrab; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_gest_material_id_ordtrab ON public.gest_material USING btree (id_ordtrab);


--
-- Name: idx_gest_material_id_recepcion; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_gest_material_id_recepcion ON public.gest_material USING btree (id_recepcion);


--
-- Name: idx_gest_material_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_gest_material_id_usu ON public.gest_material USING btree (id_usu);


--
-- Name: idx_iva_compra_id_compra; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_iva_compra_id_compra ON public.iva_compra USING btree (id_compra);


--
-- Name: idx_iva_venta_id_factura; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_iva_venta_id_factura ON public.iva_venta USING btree (id_factura);


--
-- Name: idx_material_id_impuesto; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_material_id_impuesto ON public.material USING btree (id_impuesto);


--
-- Name: idx_material_id_unidad; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_material_id_unidad ON public.material USING btree (id_unidad);


--
-- Name: idx_modelo_id_marca; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_modelo_id_marca ON public.modelo USING btree (id_marca);


--
-- Name: idx_nota_creditocomp_id_compra; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_nota_creditocomp_id_compra ON public.nota_creditocomp USING btree (id_compra);


--
-- Name: idx_nota_creditocomp_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_nota_creditocomp_id_estado ON public.nota_creditocomp USING btree (id_estado);


--
-- Name: idx_nota_creditocomp_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_nota_creditocomp_id_sucursal ON public.nota_creditocomp USING btree (id_sucursal);


--
-- Name: idx_nota_creditocomp_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_nota_creditocomp_id_usu ON public.nota_creditocomp USING btree (id_usu);


--
-- Name: idx_nota_debitocomp_id_compra; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_nota_debitocomp_id_compra ON public.nota_debitocomp USING btree (id_compra);


--
-- Name: idx_nota_debitocomp_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_nota_debitocomp_id_estado ON public.nota_debitocomp USING btree (id_estado);


--
-- Name: idx_nota_debitocomp_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_nota_debitocomp_id_usu ON public.nota_debitocomp USING btree (id_usu);


--
-- Name: idx_ord_compra_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_ord_compra_id_estado ON public.ord_compra USING btree (id_estado);


--
-- Name: idx_ord_compra_id_pedido; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_ord_compra_id_pedido ON public.ord_compra USING btree (id_pedido);


--
-- Name: idx_ord_compra_id_proveedor; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_ord_compra_id_proveedor ON public.ord_compra USING btree (id_proveedor);


--
-- Name: idx_ord_compra_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_ord_compra_id_sucursal ON public.ord_compra USING btree (id_sucursal);


--
-- Name: idx_ord_compra_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_ord_compra_id_usu ON public.ord_compra USING btree (id_usu);


--
-- Name: idx_orden_trabajo_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_orden_trabajo_id_estado ON public.orden_trabajo USING btree (id_estado);


--
-- Name: idx_orden_trabajo_id_presupuesto; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_orden_trabajo_id_presupuesto ON public.orden_trabajo USING btree (id_presupuesto);


--
-- Name: idx_orden_trabajo_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_orden_trabajo_id_sucursal ON public.orden_trabajo USING btree (id_sucursal);


--
-- Name: idx_orden_trabajo_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_orden_trabajo_id_usu ON public.orden_trabajo USING btree (id_usu);


--
-- Name: idx_orden_trabajo_id_vehiculo; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_orden_trabajo_id_vehiculo ON public.orden_trabajo USING btree (id_vehiculo);


--
-- Name: idx_paginas_id_modulo; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_paginas_id_modulo ON public.paginas USING btree (id_modulo);


--
-- Name: idx_pedido_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_pedido_id_estado ON public.pedido USING btree (id_estado);


--
-- Name: idx_pedido_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_pedido_id_sucursal ON public.pedido USING btree (id_sucursal);


--
-- Name: idx_pedido_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_pedido_id_usu ON public.pedido USING btree (id_usu);


--
-- Name: idx_permisos_id_pag; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_permisos_id_pag ON public.permisos USING btree (id_pag);


--
-- Name: idx_piezas_id_impuesto; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_piezas_id_impuesto ON public.piezas USING btree (id_impuesto);


--
-- Name: idx_piezas_id_tipvehiculo; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_piezas_id_tipvehiculo ON public.piezas USING btree (id_tipvehiculo);


--
-- Name: idx_presupuesto_id_cliente; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_presupuesto_id_cliente ON public.presupuesto USING btree (id_cliente);


--
-- Name: idx_presupuesto_id_diagnostico; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_presupuesto_id_diagnostico ON public.presupuesto USING btree (id_diagnostico);


--
-- Name: idx_presupuesto_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_presupuesto_id_estado ON public.presupuesto USING btree (id_estado);


--
-- Name: idx_presupuesto_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_presupuesto_id_sucursal ON public.presupuesto USING btree (id_sucursal);


--
-- Name: idx_presupuesto_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_presupuesto_id_usu ON public.presupuesto USING btree (id_usu);


--
-- Name: idx_proveedor_id_ciudad; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_proveedor_id_ciudad ON public.proveedor USING btree (id_ciudad);


--
-- Name: idx_recaudaciones_adepositar_id_arqueo; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_recaudaciones_adepositar_id_arqueo ON public.recaudaciones_adepositar USING btree (id_arqueo);


--
-- Name: idx_recaudaciones_adepositar_id_forma; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_recaudaciones_adepositar_id_forma ON public.recaudaciones_adepositar USING btree (id_forma);


--
-- Name: idx_recepcion_id_cliente; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_recepcion_id_cliente ON public.recepcion USING btree (id_cliente);


--
-- Name: idx_recepcion_id_combustible; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_recepcion_id_combustible ON public.recepcion USING btree (id_combustible);


--
-- Name: idx_recepcion_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_recepcion_id_estado ON public.recepcion USING btree (id_estado);


--
-- Name: idx_recepcion_id_nivel; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_recepcion_id_nivel ON public.recepcion USING btree (id_nivel);


--
-- Name: idx_recepcion_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_recepcion_id_sucursal ON public.recepcion USING btree (id_sucursal);


--
-- Name: idx_recepcion_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_recepcion_id_usu ON public.recepcion USING btree (id_usu);


--
-- Name: idx_recepcion_id_vehiculo; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_recepcion_id_vehiculo ON public.recepcion USING btree (id_vehiculo);


--
-- Name: idx_remision_id_depositoorigen; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_remision_id_depositoorigen ON public.remision USING btree (id_depositoorigen);


--
-- Name: idx_remision_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_remision_id_estado ON public.remision USING btree (id_estado);


--
-- Name: idx_remision_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_remision_id_usu ON public.remision USING btree (id_usu);


--
-- Name: idx_stock_id_deposito; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_stock_id_deposito ON public.stock USING btree (id_deposito);


--
-- Name: idx_tarjetas_id_martarje; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_tarjetas_id_martarje ON public.tarjetas USING btree (id_martarje);


--
-- Name: idx_timbrado_id_tipo; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_timbrado_id_tipo ON public.timbrado USING btree (id_tipo);


--
-- Name: idx_trabajos_realizados_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_trabajos_realizados_id_estado ON public.trabajos_realizados USING btree (id_estado);


--
-- Name: idx_trabajos_realizados_id_ordtrab; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_trabajos_realizados_id_ordtrab ON public.trabajos_realizados USING btree (id_ordtrab);


--
-- Name: idx_trabajos_realizados_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_trabajos_realizados_id_sucursal ON public.trabajos_realizados USING btree (id_sucursal);


--
-- Name: idx_trabajos_realizados_id_usu; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_trabajos_realizados_id_usu ON public.trabajos_realizados USING btree (id_usu);


--
-- Name: idx_usuario_id_estado; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_usuario_id_estado ON public.usuario USING btree (id_estado);


--
-- Name: idx_usuario_id_funcionario; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_usuario_id_funcionario ON public.usuario USING btree (id_funcionario);


--
-- Name: idx_usuario_id_grupo; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_usuario_id_grupo ON public.usuario USING btree (id_grupo);


--
-- Name: idx_usuario_id_sucursal; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_usuario_id_sucursal ON public.usuario USING btree (id_sucursal);


--
-- Name: idx_vehiculo_id_color; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_vehiculo_id_color ON public.vehiculo USING btree (id_color);


--
-- Name: idx_vehiculo_id_marca; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_vehiculo_id_marca ON public.vehiculo USING btree (id_marca);


--
-- Name: idx_vehiculo_id_modelo; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_vehiculo_id_modelo ON public.vehiculo USING btree (id_modelo);


--
-- Name: idx_vehiculo_id_seguro; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_vehiculo_id_seguro ON public.vehiculo USING btree (id_seguro);


--
-- Name: idx_vehiculo_id_tipvehiculo; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_vehiculo_id_tipvehiculo ON public.vehiculo USING btree (id_tipvehiculo);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: detalle_ajuste ajuste_detalle_ajuste_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ajuste
    ADD CONSTRAINT ajuste_detalle_ajuste_fk FOREIGN KEY (id_ajuste) REFERENCES public.ajuste(id_ajuste);


--
-- Name: ajuste ajuste_id_sucursal_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ajuste
    ADD CONSTRAINT ajuste_id_sucursal_fkey FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: arqueo aperturacierrecaja_arqueo_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.arqueo
    ADD CONSTRAINT aperturacierrecaja_arqueo_fk FOREIGN KEY (id_apcica) REFERENCES public.aperturacierrecaja(id_apcica);


--
-- Name: cobros aperturacierrecaja_cobros_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cobros
    ADD CONSTRAINT aperturacierrecaja_cobros_fk FOREIGN KEY (id_apcica) REFERENCES public.aperturacierrecaja(id_apcica);


--
-- Name: recaudaciones_adepositar arqueo_recaudaciones_adepositar_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recaudaciones_adepositar
    ADD CONSTRAINT arqueo_recaudaciones_adepositar_fk FOREIGN KEY (id_arqueo) REFERENCES public.arqueo(id_arqueo);


--
-- Name: cobros banco_cobros_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cobros
    ADD CONSTRAINT banco_cobros_fk FOREIGN KEY (id_banco) REFERENCES public.banco(id_banco);


--
-- Name: cliente barrio_cliente_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cliente
    ADD CONSTRAINT barrio_cliente_fk FOREIGN KEY (id_barrio) REFERENCES public.barrio(id_barrio);


--
-- Name: aperturacierrecaja caja_aperturacierrecaja_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.aperturacierrecaja
    ADD CONSTRAINT caja_aperturacierrecaja_fk FOREIGN KEY (id_caja) REFERENCES public.caja(id_caja);


--
-- Name: funcionario cargo_funcionario_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.funcionario
    ADD CONSTRAINT cargo_funcionario_fk FOREIGN KEY (id_cargo) REFERENCES public.cargo(id_cargo);


--
-- Name: barrio ciudad_barrio_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.barrio
    ADD CONSTRAINT ciudad_barrio_fk FOREIGN KEY (id_ciudad) REFERENCES public.ciudad(id_ciudad);


--
-- Name: cliente ciudad_cliente_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cliente
    ADD CONSTRAINT ciudad_cliente_fk FOREIGN KEY (id_ciudad) REFERENCES public.ciudad(id_ciudad);


--
-- Name: funcionario ciudad_funcionario_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.funcionario
    ADD CONSTRAINT ciudad_funcionario_fk FOREIGN KEY (id_ciudad) REFERENCES public.ciudad(id_ciudad);


--
-- Name: proveedor ciudad_proveedor_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.proveedor
    ADD CONSTRAINT ciudad_proveedor_fk FOREIGN KEY (id_ciudad) REFERENCES public.ciudad(id_ciudad);


--
-- Name: factura cliente_factura_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura
    ADD CONSTRAINT cliente_factura_fk FOREIGN KEY (id_cliente) REFERENCES public.cliente(id_cliente);


--
-- Name: presupuesto cliente_presupuesto_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.presupuesto
    ADD CONSTRAINT cliente_presupuesto_fk FOREIGN KEY (id_cliente) REFERENCES public.cliente(id_cliente);


--
-- Name: recepcion cliente_recepcion_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recepcion
    ADD CONSTRAINT cliente_recepcion_fk FOREIGN KEY (id_cliente) REFERENCES public.cliente(id_cliente);


--
-- Name: vehiculo color_vehiculo_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vehiculo
    ADD CONSTRAINT color_vehiculo_fk FOREIGN KEY (id_color) REFERENCES public.color(id_color);


--
-- Name: recepcion combustible_recepcion_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recepcion
    ADD CONSTRAINT combustible_recepcion_fk FOREIGN KEY (id_combustible) REFERENCES public.combustible(id_combustible);


--
-- Name: detalle_ccalidad control_calidad_detalle_ccalidad_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ccalidad
    ADD CONSTRAINT control_calidad_detalle_ccalidad_fk FOREIGN KEY (id_ccalidad) REFERENCES public.control_calidad(id_ccalidad);


--
-- Name: cobros cuentas_acobrar_cobros_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cobros
    ADD CONSTRAINT cuentas_acobrar_cobros_fk FOREIGN KEY (id_ctacobrar) REFERENCES public.cuentas_acobrar(id_ctacobrar);


--
-- Name: det_prep_pza damage_det_prep_pza_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.det_prep_pza
    ADD CONSTRAINT damage_det_prep_pza_fk FOREIGN KEY (id_damage) REFERENCES public.damage(id_damage);


--
-- Name: detalle_diagnostico damage_detalle_diagnostico_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_diagnostico
    ADD CONSTRAINT damage_detalle_diagnostico_fk FOREIGN KEY (id_damage) REFERENCES public.damage(id_damage);


--
-- Name: detalle_ord_piezas damage_detalle_ord_piezas_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ord_piezas
    ADD CONSTRAINT damage_detalle_ord_piezas_fk FOREIGN KEY (id_damage) REFERENCES public.damage(id_damage);


--
-- Name: arqueo denominacion_arqueo_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.arqueo
    ADD CONSTRAINT denominacion_arqueo_fk FOREIGN KEY (id_deno) REFERENCES public.denominacion(id_deno);


--
-- Name: remision deposito_remision_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.remision
    ADD CONSTRAINT deposito_remision_fk FOREIGN KEY (id_depositoorigen) REFERENCES public.deposito(id_deposito);


--
-- Name: stock deposito_stock_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock
    ADD CONSTRAINT deposito_stock_fk FOREIGN KEY (id_deposito) REFERENCES public.deposito(id_deposito);


--
-- Name: vehiculo det_modelo_vehiculo_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vehiculo
    ADD CONSTRAINT det_modelo_vehiculo_fk FOREIGN KEY (id_modelo, id_marca, id_tipvehiculo) REFERENCES public.det_modelo(id_modelo, id_marca, id_tipvehiculo);


--
-- Name: detalle_diagnostico diagnostico_detalle_diagnostico_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_diagnostico
    ADD CONSTRAINT diagnostico_detalle_diagnostico_fk FOREIGN KEY (id_diagnostico) REFERENCES public.diagnostico(id_diagnostico);


--
-- Name: presupuesto diagnostico_presupuesto_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.presupuesto
    ADD CONSTRAINT diagnostico_presupuesto_fk FOREIGN KEY (id_diagnostico) REFERENCES public.diagnostico(id_diagnostico);


--
-- Name: ajuste estado_ajuste_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ajuste
    ADD CONSTRAINT estado_ajuste_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: aperturacierrecaja estado_aperturacierrecaja_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.aperturacierrecaja
    ADD CONSTRAINT estado_aperturacierrecaja_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: cobros estado_cobros_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cobros
    ADD CONSTRAINT estado_cobros_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: control_calidad estado_control_calidad_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.control_calidad
    ADD CONSTRAINT estado_control_calidad_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: cuentas_acobrar estado_cuentas_acobrar_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cuentas_acobrar
    ADD CONSTRAINT estado_cuentas_acobrar_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: diagnostico estado_diagnostico_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.diagnostico
    ADD CONSTRAINT estado_diagnostico_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: factura_compra estado_factura_compra_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura_compra
    ADD CONSTRAINT estado_factura_compra_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: factura estado_factura_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura
    ADD CONSTRAINT estado_factura_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: garantia estado_garantia_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.garantia
    ADD CONSTRAINT estado_garantia_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: gest_material estado_gest_material_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gest_material
    ADD CONSTRAINT estado_gest_material_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: nota_creditocomp estado_nota_creditocomp_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nota_creditocomp
    ADD CONSTRAINT estado_nota_creditocomp_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: nota_debitocomp estado_nota_debitocomp_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nota_debitocomp
    ADD CONSTRAINT estado_nota_debitocomp_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: ord_compra estado_ord_compra_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ord_compra
    ADD CONSTRAINT estado_ord_compra_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: orden_trabajo estado_orden_trabajo_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orden_trabajo
    ADD CONSTRAINT estado_orden_trabajo_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: pedido estado_pedido_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pedido
    ADD CONSTRAINT estado_pedido_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: presupuesto estado_presupuesto_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.presupuesto
    ADD CONSTRAINT estado_presupuesto_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: recepcion estado_recepcion_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recepcion
    ADD CONSTRAINT estado_recepcion_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: remision estado_remision_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.remision
    ADD CONSTRAINT estado_remision_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: trabajos_realizados estado_trabajos_realizados_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.trabajos_realizados
    ADD CONSTRAINT estado_trabajos_realizados_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: usuario estado_usuario_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuario
    ADD CONSTRAINT estado_usuario_fk FOREIGN KEY (id_estado) REFERENCES public.estado(id_estado);


--
-- Name: detalle_ccalidad etapas_detalle_ccalidad_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ccalidad
    ADD CONSTRAINT etapas_detalle_ccalidad_fk FOREIGN KEY (id_etapa) REFERENCES public.etapas(id_etapa);


--
-- Name: cuentas_apagar factura_compra_cuentas_apagar_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cuentas_apagar
    ADD CONSTRAINT factura_compra_cuentas_apagar_fk FOREIGN KEY (id_compra) REFERENCES public.factura_compra(id_compra);


--
-- Name: detalle_compra factura_compra_detalle_compra_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_compra
    ADD CONSTRAINT factura_compra_detalle_compra_fk FOREIGN KEY (id_compra) REFERENCES public.factura_compra(id_compra);


--
-- Name: factura_compra factura_compra_id_sucursal_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura_compra
    ADD CONSTRAINT factura_compra_id_sucursal_fkey FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: iva_compra factura_compra_iva_compra_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.iva_compra
    ADD CONSTRAINT factura_compra_iva_compra_fk FOREIGN KEY (id_compra) REFERENCES public.factura_compra(id_compra);


--
-- Name: nota_creditocomp factura_compra_nota_creditocomp_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nota_creditocomp
    ADD CONSTRAINT factura_compra_nota_creditocomp_fk FOREIGN KEY (id_compra) REFERENCES public.factura_compra(id_compra);


--
-- Name: nota_debitocomp factura_compra_nota_debitocomp_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nota_debitocomp
    ADD CONSTRAINT factura_compra_nota_debitocomp_fk FOREIGN KEY (id_compra) REFERENCES public.factura_compra(id_compra);


--
-- Name: cuentas_acobrar factura_cuentas_acobrar_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cuentas_acobrar
    ADD CONSTRAINT factura_cuentas_acobrar_fk FOREIGN KEY (id_factura) REFERENCES public.factura(id_factura);


--
-- Name: detalle_factura factura_detalle_factura_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_factura
    ADD CONSTRAINT factura_detalle_factura_fk FOREIGN KEY (id_factura) REFERENCES public.factura(id_factura);


--
-- Name: iva_venta factura_iva_venta_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.iva_venta
    ADD CONSTRAINT factura_iva_venta_fk FOREIGN KEY (id_factura) REFERENCES public.factura(id_factura);


--
-- Name: arqueo formapago_arqueo_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.arqueo
    ADD CONSTRAINT formapago_arqueo_fk FOREIGN KEY (id_forma) REFERENCES public.formapago(id_forma);


--
-- Name: cobros formapago_cobros_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cobros
    ADD CONSTRAINT formapago_cobros_fk FOREIGN KEY (id_forma) REFERENCES public.formapago(id_forma);


--
-- Name: recaudaciones_adepositar formapago_recaudaciones_adepositar_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recaudaciones_adepositar
    ADD CONSTRAINT formapago_recaudaciones_adepositar_fk FOREIGN KEY (id_forma) REFERENCES public.formapago(id_forma);


--
-- Name: detalle_trab_real funcionario_detalle_trab_real_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_trab_real
    ADD CONSTRAINT funcionario_detalle_trab_real_fk FOREIGN KEY (id_funcionario) REFERENCES public.funcionario(id_funcionario);


--
-- Name: gest_material funcionario_gest_material_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gest_material
    ADD CONSTRAINT funcionario_gest_material_fk FOREIGN KEY (id_funcionario) REFERENCES public.funcionario(id_funcionario);


--
-- Name: usuario funcionario_usuario_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuario
    ADD CONSTRAINT funcionario_usuario_fk FOREIGN KEY (id_funcionario) REFERENCES public.funcionario(id_funcionario);


--
-- Name: detalle_gmat gest_material_detalle_gmat_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_gmat
    ADD CONSTRAINT gest_material_detalle_gmat_fk FOREIGN KEY (id_gmaterial) REFERENCES public.gest_material(id_gmaterial);


--
-- Name: permisos grupo_permisos_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.permisos
    ADD CONSTRAINT grupo_permisos_fk FOREIGN KEY (id_grupo) REFERENCES public.grupo(id_grupo);


--
-- Name: usuario grupo_usuario_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuario
    ADD CONSTRAINT grupo_usuario_fk FOREIGN KEY (id_grupo) REFERENCES public.grupo(id_grupo);


--
-- Name: material impuesto_material_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.material
    ADD CONSTRAINT impuesto_material_fk FOREIGN KEY (id_impuesto) REFERENCES public.impuesto(id_impuesto);


--
-- Name: piezas impuesto_piezas_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.piezas
    ADD CONSTRAINT impuesto_piezas_fk FOREIGN KEY (id_impuesto) REFERENCES public.impuesto(id_impuesto);


--
-- Name: modelo marca_modelo_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.modelo
    ADD CONSTRAINT marca_modelo_fk FOREIGN KEY (id_marca) REFERENCES public.marca(id_marca);


--
-- Name: tarjetas marca_tarjeta_tarjetas_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tarjetas
    ADD CONSTRAINT marca_tarjeta_tarjetas_fk FOREIGN KEY (id_martarje) REFERENCES public.marca_tarjeta(id_martarje);


--
-- Name: detalle_ord_compra material_det_ord_compra_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ord_compra
    ADD CONSTRAINT material_det_ord_compra_fk FOREIGN KEY (id_material) REFERENCES public.material(id_material);


--
-- Name: detalle_compra material_detalle_compra_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_compra
    ADD CONSTRAINT material_detalle_compra_fk FOREIGN KEY (id_material) REFERENCES public.material(id_material);


--
-- Name: detalle_pedido material_detalle_pedido_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_pedido
    ADD CONSTRAINT material_detalle_pedido_fk FOREIGN KEY (id_material) REFERENCES public.material(id_material);


--
-- Name: detalle_remision material_detalle_remision_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_remision
    ADD CONSTRAINT material_detalle_remision_fk FOREIGN KEY (id_material) REFERENCES public.material(id_material);


--
-- Name: stock material_stock_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock
    ADD CONSTRAINT material_stock_fk FOREIGN KEY (id_material) REFERENCES public.material(id_material);


--
-- Name: det_modelo modelo_det_modelo_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.det_modelo
    ADD CONSTRAINT modelo_det_modelo_fk FOREIGN KEY (id_modelo, id_marca) REFERENCES public.modelo(id_modelo, id_marca);


--
-- Name: paginas modulos_paginas_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.paginas
    ADD CONSTRAINT modulos_paginas_fk FOREIGN KEY (id_modulo) REFERENCES public.modulos(id_modulo);


--
-- Name: detalle_ajuste motivo_ajuste_detalle_ajuste_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ajuste
    ADD CONSTRAINT motivo_ajuste_detalle_ajuste_fk FOREIGN KEY (id_motivoajuste) REFERENCES public.motivo_ajuste(id_motivoajuste);


--
-- Name: garantia motivo_garantia_garantia_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.garantia
    ADD CONSTRAINT motivo_garantia_garantia_fk FOREIGN KEY (id_motgar) REFERENCES public.motivo_garantia(id_motgar);


--
-- Name: cliente nacionalidad_cliente_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cliente
    ADD CONSTRAINT nacionalidad_cliente_fk FOREIGN KEY (id_nacionalidad) REFERENCES public.nacionalidad(id_nacionalidad);


--
-- Name: recepcion nivel_recepcion_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recepcion
    ADD CONSTRAINT nivel_recepcion_fk FOREIGN KEY (id_nivel) REFERENCES public.nivel(id_nivel);


--
-- Name: detalle_ncreditocomp nota_creditocomp_detalle_ncreditocomp_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ncreditocomp
    ADD CONSTRAINT nota_creditocomp_detalle_ncreditocomp_fk FOREIGN KEY (id_ncredcomp) REFERENCES public.nota_creditocomp(id_ncredcomp);


--
-- Name: detalle_ndebitocomp nota_debitocomp_detalle_ndebitocomp_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ndebitocomp
    ADD CONSTRAINT nota_debitocomp_detalle_ndebitocomp_fk FOREIGN KEY (id_ndebcomp) REFERENCES public.nota_debitocomp(id_ndebcomp);


--
-- Name: detalle_ord_compra ord_compra_det_ord_compra_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ord_compra
    ADD CONSTRAINT ord_compra_det_ord_compra_fk FOREIGN KEY (id_ord_compra) REFERENCES public.ord_compra(id_ord_compra);


--
-- Name: factura_compra ord_compra_factura_compra_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura_compra
    ADD CONSTRAINT ord_compra_factura_compra_fk FOREIGN KEY (id_ord_compra) REFERENCES public.ord_compra(id_ord_compra);


--
-- Name: ord_compra ord_compra_id_sucursal_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ord_compra
    ADD CONSTRAINT ord_compra_id_sucursal_fkey FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: detalle_ord_piezas orden_trabajo_detalle_ord_piezas_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ord_piezas
    ADD CONSTRAINT orden_trabajo_detalle_ord_piezas_fk FOREIGN KEY (id_ordtrab) REFERENCES public.orden_trabajo(id_ordtrab);


--
-- Name: gest_material orden_trabajo_gest_material_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gest_material
    ADD CONSTRAINT orden_trabajo_gest_material_fk FOREIGN KEY (id_ordtrab) REFERENCES public.orden_trabajo(id_ordtrab);


--
-- Name: trabajos_realizados orden_trabajo_trabajos_realizados_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.trabajos_realizados
    ADD CONSTRAINT orden_trabajo_trabajos_realizados_fk FOREIGN KEY (id_ordtrab) REFERENCES public.orden_trabajo(id_ordtrab);


--
-- Name: permisos paginas_permisos_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.permisos
    ADD CONSTRAINT paginas_permisos_fk FOREIGN KEY (id_pag) REFERENCES public.paginas(id_pag);


--
-- Name: detalle_pedido pedido_detalle_pedido_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_pedido
    ADD CONSTRAINT pedido_detalle_pedido_fk FOREIGN KEY (id_pedido) REFERENCES public.pedido(id_pedido);


--
-- Name: ord_compra pedido_ord_compra_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ord_compra
    ADD CONSTRAINT pedido_ord_compra_fk FOREIGN KEY (id_pedido) REFERENCES public.pedido(id_pedido);


--
-- Name: det_prep_pza piezas_det_prep_pza_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.det_prep_pza
    ADD CONSTRAINT piezas_det_prep_pza_fk FOREIGN KEY (id_piezas) REFERENCES public.piezas(id_piezas);


--
-- Name: detalle_diagnostico piezas_detalle_diagnostico_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_diagnostico
    ADD CONSTRAINT piezas_detalle_diagnostico_fk FOREIGN KEY (id_piezas) REFERENCES public.piezas(id_piezas);


--
-- Name: detalle_factura piezas_detalle_factura_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_factura
    ADD CONSTRAINT piezas_detalle_factura_fk FOREIGN KEY (id_piezas) REFERENCES public.piezas(id_piezas);


--
-- Name: detalle_ord_piezas piezas_detalle_ord_piezas_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ord_piezas
    ADD CONSTRAINT piezas_detalle_ord_piezas_fk FOREIGN KEY (id_piezas) REFERENCES public.piezas(id_piezas);


--
-- Name: detalle_trab_real piezas_detalle_trab_real_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_trab_real
    ADD CONSTRAINT piezas_detalle_trab_real_fk FOREIGN KEY (id_piezas) REFERENCES public.piezas(id_piezas);


--
-- Name: det_prep_pza presupuesto_det_prep_pza_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.det_prep_pza
    ADD CONSTRAINT presupuesto_det_prep_pza_fk FOREIGN KEY (id_presupuesto) REFERENCES public.presupuesto(id_presupuesto);


--
-- Name: factura presupuesto_factura_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura
    ADD CONSTRAINT presupuesto_factura_fk FOREIGN KEY (id_presupuesto) REFERENCES public.presupuesto(id_presupuesto);


--
-- Name: orden_trabajo presupuesto_orden_trabajo_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orden_trabajo
    ADD CONSTRAINT presupuesto_orden_trabajo_fk FOREIGN KEY (id_presupuesto) REFERENCES public.presupuesto(id_presupuesto);


--
-- Name: factura_compra proveedor_factura_compra_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura_compra
    ADD CONSTRAINT proveedor_factura_compra_fk FOREIGN KEY (id_proveedor) REFERENCES public.proveedor(id_proveedor);


--
-- Name: ord_compra proveedor_ord_compra_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ord_compra
    ADD CONSTRAINT proveedor_ord_compra_fk FOREIGN KEY (id_proveedor) REFERENCES public.proveedor(id_proveedor);


--
-- Name: diagnostico recepcion_diagnostico_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.diagnostico
    ADD CONSTRAINT recepcion_diagnostico_fk FOREIGN KEY (id_recepcion) REFERENCES public.recepcion(id_recepcion);


--
-- Name: garantia recepcion_garantia_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.garantia
    ADD CONSTRAINT recepcion_garantia_fk FOREIGN KEY (id_recepcion) REFERENCES public.recepcion(id_recepcion);


--
-- Name: gest_material recepcion_gest_material_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gest_material
    ADD CONSTRAINT recepcion_gest_material_fk FOREIGN KEY (id_recepcion) REFERENCES public.recepcion(id_recepcion);


--
-- Name: detalle_remision remision_detalle_remision_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_remision
    ADD CONSTRAINT remision_detalle_remision_fk FOREIGN KEY (id_remision) REFERENCES public.remision(id_remision);


--
-- Name: vehiculo seguro_vehiculo_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vehiculo
    ADD CONSTRAINT seguro_vehiculo_fk FOREIGN KEY (id_seguro) REFERENCES public.seguro(id_seguro);


--
-- Name: detalle_ajuste stock_detalle_ajuste_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ajuste
    ADD CONSTRAINT stock_detalle_ajuste_fk FOREIGN KEY (id_material, id_deposito) REFERENCES public.stock(id_material, id_deposito);


--
-- Name: detalle_gmat stock_detalle_gmat_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_gmat
    ADD CONSTRAINT stock_detalle_gmat_fk FOREIGN KEY (id_material, id_deposito) REFERENCES public.stock(id_material, id_deposito);


--
-- Name: detalle_ncreditocomp stock_detalle_ncreditocomp_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ncreditocomp
    ADD CONSTRAINT stock_detalle_ncreditocomp_fk FOREIGN KEY (id_material, id_deposito) REFERENCES public.stock(id_material, id_deposito);


--
-- Name: detalle_ndebitocomp stock_detalle_ndebitocomp_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_ndebitocomp
    ADD CONSTRAINT stock_detalle_ndebitocomp_fk FOREIGN KEY (id_material, id_deposito) REFERENCES public.stock(id_material, id_deposito);


--
-- Name: aperturacierrecaja sucursal_aperturacierrecaja_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.aperturacierrecaja
    ADD CONSTRAINT sucursal_aperturacierrecaja_fk FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: control_calidad sucursal_control_calidad_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.control_calidad
    ADD CONSTRAINT sucursal_control_calidad_fk FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: deposito sucursal_deposito_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.deposito
    ADD CONSTRAINT sucursal_deposito_fk FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: diagnostico sucursal_diagnostico_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.diagnostico
    ADD CONSTRAINT sucursal_diagnostico_fk FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: factura sucursal_factura_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura
    ADD CONSTRAINT sucursal_factura_fk FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: garantia sucursal_garantia_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.garantia
    ADD CONSTRAINT sucursal_garantia_fk FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: nota_creditocomp sucursal_nota_creditocomp_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nota_creditocomp
    ADD CONSTRAINT sucursal_nota_creditocomp_fk FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: orden_trabajo sucursal_orden_trabajo_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orden_trabajo
    ADD CONSTRAINT sucursal_orden_trabajo_fk FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: pedido sucursal_pedido_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pedido
    ADD CONSTRAINT sucursal_pedido_fk FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: presupuesto sucursal_presupuesto_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.presupuesto
    ADD CONSTRAINT sucursal_presupuesto_fk FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: recepcion sucursal_recepcion_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recepcion
    ADD CONSTRAINT sucursal_recepcion_fk FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: trabajos_realizados sucursal_trabajos_realizados_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.trabajos_realizados
    ADD CONSTRAINT sucursal_trabajos_realizados_fk FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: usuario sucursal_usuario_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuario
    ADD CONSTRAINT sucursal_usuario_fk FOREIGN KEY (id_sucursal) REFERENCES public.sucursal(id_sucursal);


--
-- Name: cobros tarjetas_cobros_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cobros
    ADD CONSTRAINT tarjetas_cobros_fk FOREIGN KEY (id_tarjetas) REFERENCES public.tarjetas(id_tarjetas);


--
-- Name: factura timbrado_factura_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura
    ADD CONSTRAINT timbrado_factura_fk FOREIGN KEY (id_timbrado) REFERENCES public.timbrado(id_timbrado);


--
-- Name: timbrado timbrado_id_tipo_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.timbrado
    ADD CONSTRAINT timbrado_id_tipo_fkey FOREIGN KEY (id_tipo) REFERENCES public.tipo_documento(id_tipo);


--
-- Name: det_modelo tipo_vehiculo_det_modelo_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.det_modelo
    ADD CONSTRAINT tipo_vehiculo_det_modelo_fk FOREIGN KEY (id_tipvehiculo) REFERENCES public.tipo_vehiculo(id_tipvehiculo);


--
-- Name: piezas tipo_vehiculo_piezas_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.piezas
    ADD CONSTRAINT tipo_vehiculo_piezas_fk FOREIGN KEY (id_tipvehiculo) REFERENCES public.tipo_vehiculo(id_tipvehiculo);


--
-- Name: control_calidad trabajos_realizados_control_calidad_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.control_calidad
    ADD CONSTRAINT trabajos_realizados_control_calidad_fk FOREIGN KEY (id_trabreal) REFERENCES public.trabajos_realizados(id_trabreal);


--
-- Name: detalle_trab_real trabajos_realizados_detalle_trab_real_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detalle_trab_real
    ADD CONSTRAINT trabajos_realizados_detalle_trab_real_fk FOREIGN KEY (id_trabreal) REFERENCES public.trabajos_realizados(id_trabreal);


--
-- Name: material unidad_medida_material_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.material
    ADD CONSTRAINT unidad_medida_material_fk FOREIGN KEY (id_unidad) REFERENCES public.unidad_medida(id_unidad);


--
-- Name: ajuste usuario_ajuste_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ajuste
    ADD CONSTRAINT usuario_ajuste_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: aperturacierrecaja usuario_aperturacierrecaja_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.aperturacierrecaja
    ADD CONSTRAINT usuario_aperturacierrecaja_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: cobros usuario_cobros_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cobros
    ADD CONSTRAINT usuario_cobros_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: control_calidad usuario_control_calidad_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.control_calidad
    ADD CONSTRAINT usuario_control_calidad_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: diagnostico usuario_diagnostico_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.diagnostico
    ADD CONSTRAINT usuario_diagnostico_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: factura_compra usuario_factura_compra_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura_compra
    ADD CONSTRAINT usuario_factura_compra_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: factura usuario_factura_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.factura
    ADD CONSTRAINT usuario_factura_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: garantia usuario_garantia_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.garantia
    ADD CONSTRAINT usuario_garantia_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: gest_material usuario_gest_material_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gest_material
    ADD CONSTRAINT usuario_gest_material_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: nota_creditocomp usuario_nota_creditocomp_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nota_creditocomp
    ADD CONSTRAINT usuario_nota_creditocomp_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: nota_debitocomp usuario_nota_debitocomp_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nota_debitocomp
    ADD CONSTRAINT usuario_nota_debitocomp_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: ord_compra usuario_ord_compra_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ord_compra
    ADD CONSTRAINT usuario_ord_compra_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: orden_trabajo usuario_orden_trabajo_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orden_trabajo
    ADD CONSTRAINT usuario_orden_trabajo_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: pedido usuario_pedido_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pedido
    ADD CONSTRAINT usuario_pedido_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: presupuesto usuario_presupuesto_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.presupuesto
    ADD CONSTRAINT usuario_presupuesto_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: recepcion usuario_recepcion_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recepcion
    ADD CONSTRAINT usuario_recepcion_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: remision usuario_remision_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.remision
    ADD CONSTRAINT usuario_remision_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: trabajos_realizados usuario_trabajos_realizados_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.trabajos_realizados
    ADD CONSTRAINT usuario_trabajos_realizados_fk FOREIGN KEY (id_usu) REFERENCES public.usuario(id_usu);


--
-- Name: orden_trabajo vehiculo_orden_trabajo_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orden_trabajo
    ADD CONSTRAINT vehiculo_orden_trabajo_fk FOREIGN KEY (id_vehiculo) REFERENCES public.vehiculo(id_vehiculo);


--
-- Name: recepcion vehiculo_recepcion_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recepcion
    ADD CONSTRAINT vehiculo_recepcion_fk FOREIGN KEY (id_vehiculo) REFERENCES public.vehiculo(id_vehiculo);


--
-- PostgreSQL database dump complete
--

\unrestrict vZfHYIgqX6yroae8KC98ZfKyhajkJ749M36XpOyAPWIM7ciC2jTlfkiZcfNjLFs

