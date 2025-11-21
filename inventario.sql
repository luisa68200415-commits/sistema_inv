--
-- PostgreSQL database dump
--

\restrict bancRvrWFz2wh4DITXGP6bgluDVBYr9iVxa7ndtSKu3iyuHc1E0HWVN0cqqdDER

-- Dumped from database version 18.0
-- Dumped by pg_dump version 18.0

-- Started on 2025-11-20 18:10:45

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 248 (class 1259 OID 41153)
-- Name: activos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.activos (
    id_activo integer NOT NULL,
    nombre_activo character varying(100) NOT NULL,
    id_categoria integer,
    id_estado_activo integer,
    ubicacion character varying(100),
    fecha_adquisicion date,
    fecha_fuera_servicio date,
    activo boolean DEFAULT true
);


ALTER TABLE public.activos OWNER TO postgres;

--
-- TOC entry 247 (class 1259 OID 41152)
-- Name: activos_id_activo_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.activos_id_activo_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.activos_id_activo_seq OWNER TO postgres;

--
-- TOC entry 5167 (class 0 OID 0)
-- Dependencies: 247
-- Name: activos_id_activo_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.activos_id_activo_seq OWNED BY public.activos.id_activo;


--
-- TOC entry 234 (class 1259 OID 41029)
-- Name: categorias_activos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.categorias_activos (
    id_categoria integer NOT NULL,
    nombre_categoria character varying(50) NOT NULL
);


ALTER TABLE public.categorias_activos OWNER TO postgres;

--
-- TOC entry 233 (class 1259 OID 41028)
-- Name: categorias_activos_id_categoria_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.categorias_activos_id_categoria_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.categorias_activos_id_categoria_seq OWNER TO postgres;

--
-- TOC entry 5168 (class 0 OID 0)
-- Dependencies: 233
-- Name: categorias_activos_id_categoria_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.categorias_activos_id_categoria_seq OWNED BY public.categorias_activos.id_categoria;


--
-- TOC entry 222 (class 1259 OID 40974)
-- Name: colores; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.colores (
    id_color integer NOT NULL,
    nombre_color character varying(50) NOT NULL
);


ALTER TABLE public.colores OWNER TO postgres;

--
-- TOC entry 221 (class 1259 OID 40973)
-- Name: colores_id_color_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.colores_id_color_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.colores_id_color_seq OWNER TO postgres;

--
-- TOC entry 5169 (class 0 OID 0)
-- Dependencies: 221
-- Name: colores_id_color_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.colores_id_color_seq OWNED BY public.colores.id_color;


--
-- TOC entry 260 (class 1259 OID 81974)
-- Name: compras; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.compras (
    id_compra integer NOT NULL,
    id_usuario integer NOT NULL,
    id_proveedor integer NOT NULL,
    fecha_compra timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    total_compra numeric(10,2) NOT NULL
);


ALTER TABLE public.compras OWNER TO postgres;

--
-- TOC entry 259 (class 1259 OID 81973)
-- Name: compras_id_compra_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.compras_id_compra_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.compras_id_compra_seq OWNER TO postgres;

--
-- TOC entry 5170 (class 0 OID 0)
-- Dependencies: 259
-- Name: compras_id_compra_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.compras_id_compra_seq OWNED BY public.compras.id_compra;


--
-- TOC entry 262 (class 1259 OID 81996)
-- Name: detalle_compras; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.detalle_compras (
    id_detalle integer NOT NULL,
    id_compra integer NOT NULL,
    id_variante integer NOT NULL,
    tipo_producto character varying(20) NOT NULL,
    cantidad integer NOT NULL,
    costo_unitario numeric(10,2) NOT NULL,
    subtotal numeric(10,2) NOT NULL,
    CONSTRAINT chk_costo_unitario CHECK ((costo_unitario >= (0)::numeric))
);


ALTER TABLE public.detalle_compras OWNER TO postgres;

--
-- TOC entry 261 (class 1259 OID 81995)
-- Name: detalle_compras_id_detalle_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.detalle_compras_id_detalle_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.detalle_compras_id_detalle_seq OWNER TO postgres;

--
-- TOC entry 5171 (class 0 OID 0)
-- Dependencies: 261
-- Name: detalle_compras_id_detalle_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.detalle_compras_id_detalle_seq OWNED BY public.detalle_compras.id_detalle;


--
-- TOC entry 258 (class 1259 OID 81955)
-- Name: detalle_ventas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.detalle_ventas (
    id_detalle integer NOT NULL,
    id_venta integer NOT NULL,
    id_variante integer NOT NULL,
    tipo_producto character varying(20) NOT NULL,
    cantidad integer NOT NULL,
    precio_unitario numeric(10,2) NOT NULL,
    subtotal numeric(10,2) NOT NULL
);


ALTER TABLE public.detalle_ventas OWNER TO postgres;

--
-- TOC entry 257 (class 1259 OID 81954)
-- Name: detalle_ventas_id_detalle_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.detalle_ventas_id_detalle_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.detalle_ventas_id_detalle_seq OWNER TO postgres;

--
-- TOC entry 5172 (class 0 OID 0)
-- Dependencies: 257
-- Name: detalle_ventas_id_detalle_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.detalle_ventas_id_detalle_seq OWNED BY public.detalle_ventas.id_detalle;


--
-- TOC entry 236 (class 1259 OID 41038)
-- Name: estados_activos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.estados_activos (
    id_estado_activo integer NOT NULL,
    nombre_estado character varying(50) NOT NULL
);


ALTER TABLE public.estados_activos OWNER TO postgres;

--
-- TOC entry 235 (class 1259 OID 41037)
-- Name: estados_activos_id_estado_activo_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.estados_activos_id_estado_activo_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.estados_activos_id_estado_activo_seq OWNER TO postgres;

--
-- TOC entry 5173 (class 0 OID 0)
-- Dependencies: 235
-- Name: estados_activos_id_estado_activo_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.estados_activos_id_estado_activo_seq OWNED BY public.estados_activos.id_estado_activo;


--
-- TOC entry 226 (class 1259 OID 40992)
-- Name: generos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.generos (
    id_genero integer NOT NULL,
    nombre_genero character varying(20) NOT NULL
);


ALTER TABLE public.generos OWNER TO postgres;

--
-- TOC entry 225 (class 1259 OID 40991)
-- Name: generos_id_genero_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.generos_id_genero_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.generos_id_genero_seq OWNER TO postgres;

--
-- TOC entry 5174 (class 0 OID 0)
-- Dependencies: 225
-- Name: generos_id_genero_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.generos_id_genero_seq OWNED BY public.generos.id_genero;


--
-- TOC entry 252 (class 1259 OID 41187)
-- Name: lonas_variantes; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.lonas_variantes (
    id_variante integer NOT NULL,
    id_producto integer,
    tipo_lona character varying(50) NOT NULL,
    dimensiones character varying(50) NOT NULL,
    id_color integer,
    acabado character varying(50),
    stock_actual integer DEFAULT 0,
    stock_minimo integer DEFAULT 0,
    costo_unitario numeric(10,2),
    precio_venta numeric(10,2),
    activo boolean DEFAULT true,
    nombre_lona character varying(100)
);


ALTER TABLE public.lonas_variantes OWNER TO postgres;

--
-- TOC entry 251 (class 1259 OID 41186)
-- Name: lonas_variantes_id_variante_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.lonas_variantes_id_variante_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.lonas_variantes_id_variante_seq OWNER TO postgres;

--
-- TOC entry 5175 (class 0 OID 0)
-- Dependencies: 251
-- Name: lonas_variantes_id_variante_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.lonas_variantes_id_variante_seq OWNED BY public.lonas_variantes.id_variante;


--
-- TOC entry 228 (class 1259 OID 41001)
-- Name: modelos_playera; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.modelos_playera (
    id_modelo_playera integer NOT NULL,
    nombre_modelo character varying(50) NOT NULL
);


ALTER TABLE public.modelos_playera OWNER TO postgres;

--
-- TOC entry 227 (class 1259 OID 41000)
-- Name: modelos_playera_id_modelo_playera_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.modelos_playera_id_modelo_playera_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.modelos_playera_id_modelo_playera_seq OWNER TO postgres;

--
-- TOC entry 5176 (class 0 OID 0)
-- Dependencies: 227
-- Name: modelos_playera_id_modelo_playera_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.modelos_playera_id_modelo_playera_seq OWNED BY public.modelos_playera.id_modelo_playera;


--
-- TOC entry 246 (class 1259 OID 41123)
-- Name: movimientos_inventario; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.movimientos_inventario (
    id_movimiento integer NOT NULL,
    id_tipo_movimiento integer,
    id_usuario integer,
    id_proveedor integer,
    id_variante integer,
    cantidad integer NOT NULL,
    fecha_movimiento timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    observaciones character varying(255)
);


ALTER TABLE public.movimientos_inventario OWNER TO postgres;

--
-- TOC entry 245 (class 1259 OID 41122)
-- Name: movimientos_inventario_id_movimiento_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.movimientos_inventario_id_movimiento_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.movimientos_inventario_id_movimiento_seq OWNER TO postgres;

--
-- TOC entry 5177 (class 0 OID 0)
-- Dependencies: 245
-- Name: movimientos_inventario_id_movimiento_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.movimientos_inventario_id_movimiento_seq OWNED BY public.movimientos_inventario.id_movimiento;


--
-- TOC entry 244 (class 1259 OID 41088)
-- Name: playeras_variantes; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.playeras_variantes (
    id_variante integer NOT NULL,
    id_producto integer,
    id_color integer,
    id_talla integer,
    id_genero integer,
    id_modelo_playera integer,
    stock_actual integer DEFAULT 0,
    stock_minimo integer DEFAULT 0,
    costo_unitario numeric(10,2),
    precio_venta numeric(10,2),
    activo boolean DEFAULT true,
    nombre_variante character varying(100)
);


ALTER TABLE public.playeras_variantes OWNER TO postgres;

--
-- TOC entry 243 (class 1259 OID 41087)
-- Name: playeras_variantes_id_variante_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.playeras_variantes_id_variante_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.playeras_variantes_id_variante_seq OWNER TO postgres;

--
-- TOC entry 5178 (class 0 OID 0)
-- Dependencies: 243
-- Name: playeras_variantes_id_variante_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.playeras_variantes_id_variante_seq OWNED BY public.playeras_variantes.id_variante;


--
-- TOC entry 242 (class 1259 OID 41078)
-- Name: productos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.productos (
    id_producto integer NOT NULL,
    tipo_producto character varying(50) NOT NULL
);


ALTER TABLE public.productos OWNER TO postgres;

--
-- TOC entry 241 (class 1259 OID 41077)
-- Name: productos_id_producto_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.productos_id_producto_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.productos_id_producto_seq OWNER TO postgres;

--
-- TOC entry 5179 (class 0 OID 0)
-- Dependencies: 241
-- Name: productos_id_producto_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.productos_id_producto_seq OWNED BY public.productos.id_producto;


--
-- TOC entry 232 (class 1259 OID 41019)
-- Name: proveedores; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.proveedores (
    id_proveedor integer NOT NULL,
    nombre_proveedor character varying(100) NOT NULL,
    contacto character varying(100),
    activo boolean DEFAULT true
);


ALTER TABLE public.proveedores OWNER TO postgres;

--
-- TOC entry 231 (class 1259 OID 41018)
-- Name: proveedores_id_proveedor_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.proveedores_id_proveedor_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.proveedores_id_proveedor_seq OWNER TO postgres;

--
-- TOC entry 5180 (class 0 OID 0)
-- Dependencies: 231
-- Name: proveedores_id_proveedor_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.proveedores_id_proveedor_seq OWNED BY public.proveedores.id_proveedor;


--
-- TOC entry 220 (class 1259 OID 40965)
-- Name: roles; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.roles (
    id_rol integer NOT NULL,
    nombre_rol character varying(50) NOT NULL
);


ALTER TABLE public.roles OWNER TO postgres;

--
-- TOC entry 219 (class 1259 OID 40964)
-- Name: roles_id_rol_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.roles_id_rol_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.roles_id_rol_seq OWNER TO postgres;

--
-- TOC entry 5181 (class 0 OID 0)
-- Dependencies: 219
-- Name: roles_id_rol_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.roles_id_rol_seq OWNED BY public.roles.id_rol;


--
-- TOC entry 224 (class 1259 OID 40983)
-- Name: tallas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.tallas (
    id_talla integer NOT NULL,
    nombre_talla character varying(20) NOT NULL
);


ALTER TABLE public.tallas OWNER TO postgres;

--
-- TOC entry 223 (class 1259 OID 40982)
-- Name: tallas_id_talla_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.tallas_id_talla_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.tallas_id_talla_seq OWNER TO postgres;

--
-- TOC entry 5182 (class 0 OID 0)
-- Dependencies: 223
-- Name: tallas_id_talla_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.tallas_id_talla_seq OWNED BY public.tallas.id_talla;


--
-- TOC entry 238 (class 1259 OID 41047)
-- Name: tipos_movimiento; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.tipos_movimiento (
    id_tipo_movimiento integer NOT NULL,
    nombre_movimiento character varying(50) NOT NULL
);


ALTER TABLE public.tipos_movimiento OWNER TO postgres;

--
-- TOC entry 237 (class 1259 OID 41046)
-- Name: tipos_movimiento_id_tipo_movimiento_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.tipos_movimiento_id_tipo_movimiento_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.tipos_movimiento_id_tipo_movimiento_seq OWNER TO postgres;

--
-- TOC entry 5183 (class 0 OID 0)
-- Dependencies: 237
-- Name: tipos_movimiento_id_tipo_movimiento_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.tipos_movimiento_id_tipo_movimiento_seq OWNED BY public.tipos_movimiento.id_tipo_movimiento;


--
-- TOC entry 230 (class 1259 OID 41010)
-- Name: unidades_medida; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.unidades_medida (
    id_unidad integer NOT NULL,
    nombre_unidad character varying(20) NOT NULL
);


ALTER TABLE public.unidades_medida OWNER TO postgres;

--
-- TOC entry 229 (class 1259 OID 41009)
-- Name: unidades_medida_id_unidad_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.unidades_medida_id_unidad_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.unidades_medida_id_unidad_seq OWNER TO postgres;

--
-- TOC entry 5184 (class 0 OID 0)
-- Dependencies: 229
-- Name: unidades_medida_id_unidad_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.unidades_medida_id_unidad_seq OWNED BY public.unidades_medida.id_unidad;


--
-- TOC entry 254 (class 1259 OID 49156)
-- Name: usuario_contactos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.usuario_contactos (
    id_contacto integer NOT NULL,
    id_usuario integer NOT NULL,
    tipo_contacto character varying(50) NOT NULL,
    valor_contacto character varying(100) NOT NULL
);


ALTER TABLE public.usuario_contactos OWNER TO postgres;

--
-- TOC entry 253 (class 1259 OID 49155)
-- Name: usuario_contactos_id_contacto_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.usuario_contactos_id_contacto_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.usuario_contactos_id_contacto_seq OWNER TO postgres;

--
-- TOC entry 5185 (class 0 OID 0)
-- Dependencies: 253
-- Name: usuario_contactos_id_contacto_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.usuario_contactos_id_contacto_seq OWNED BY public.usuario_contactos.id_contacto;


--
-- TOC entry 240 (class 1259 OID 41056)
-- Name: usuarios; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.usuarios (
    id_usuario integer NOT NULL,
    nombre character varying(50) NOT NULL,
    correo character varying(100) NOT NULL,
    password_hash text NOT NULL,
    id_rol integer,
    activo boolean DEFAULT true,
    apellido_paterno character varying(50),
    apellido_materno character varying(50),
    telefono character varying(10),
    foto_perfil character varying(255),
    imagen character varying(255),
    CONSTRAINT telefono_check CHECK (((char_length((telefono)::text) = 10) AND ((telefono)::text ~ '^[0-9]+$'::text)))
);


ALTER TABLE public.usuarios OWNER TO postgres;

--
-- TOC entry 239 (class 1259 OID 41055)
-- Name: usuarios_id_usuario_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.usuarios_id_usuario_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.usuarios_id_usuario_seq OWNER TO postgres;

--
-- TOC entry 5186 (class 0 OID 0)
-- Dependencies: 239
-- Name: usuarios_id_usuario_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.usuarios_id_usuario_seq OWNED BY public.usuarios.id_usuario;


--
-- TOC entry 256 (class 1259 OID 81939)
-- Name: ventas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.ventas (
    id_venta integer NOT NULL,
    id_usuario integer NOT NULL,
    fecha_venta timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    total_venta numeric(10,2) NOT NULL
);


ALTER TABLE public.ventas OWNER TO postgres;

--
-- TOC entry 255 (class 1259 OID 81938)
-- Name: ventas_id_venta_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.ventas_id_venta_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.ventas_id_venta_seq OWNER TO postgres;

--
-- TOC entry 5187 (class 0 OID 0)
-- Dependencies: 255
-- Name: ventas_id_venta_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.ventas_id_venta_seq OWNED BY public.ventas.id_venta;


--
-- TOC entry 250 (class 1259 OID 41173)
-- Name: vinilos_variantes; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.vinilos_variantes (
    id_variante integer NOT NULL,
    id_producto integer,
    tipo_adhesivo character varying(50),
    acabado character varying(50),
    dimensiones character varying(50),
    stock_actual integer,
    precio_venta numeric(10,2),
    activo boolean DEFAULT true,
    id_color integer
);


ALTER TABLE public.vinilos_variantes OWNER TO postgres;

--
-- TOC entry 249 (class 1259 OID 41172)
-- Name: vinilos_variantes_id_variante_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.vinilos_variantes_id_variante_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.vinilos_variantes_id_variante_seq OWNER TO postgres;

--
-- TOC entry 5188 (class 0 OID 0)
-- Dependencies: 249
-- Name: vinilos_variantes_id_variante_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.vinilos_variantes_id_variante_seq OWNED BY public.vinilos_variantes.id_variante;


--
-- TOC entry 4880 (class 2604 OID 41156)
-- Name: activos id_activo; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.activos ALTER COLUMN id_activo SET DEFAULT nextval('public.activos_id_activo_seq'::regclass);


--
-- TOC entry 4868 (class 2604 OID 41032)
-- Name: categorias_activos id_categoria; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.categorias_activos ALTER COLUMN id_categoria SET DEFAULT nextval('public.categorias_activos_id_categoria_seq'::regclass);


--
-- TOC entry 4861 (class 2604 OID 40977)
-- Name: colores id_color; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.colores ALTER COLUMN id_color SET DEFAULT nextval('public.colores_id_color_seq'::regclass);


--
-- TOC entry 4892 (class 2604 OID 81977)
-- Name: compras id_compra; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.compras ALTER COLUMN id_compra SET DEFAULT nextval('public.compras_id_compra_seq'::regclass);


--
-- TOC entry 4894 (class 2604 OID 81999)
-- Name: detalle_compras id_detalle; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detalle_compras ALTER COLUMN id_detalle SET DEFAULT nextval('public.detalle_compras_id_detalle_seq'::regclass);


--
-- TOC entry 4891 (class 2604 OID 81958)
-- Name: detalle_ventas id_detalle; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detalle_ventas ALTER COLUMN id_detalle SET DEFAULT nextval('public.detalle_ventas_id_detalle_seq'::regclass);


--
-- TOC entry 4869 (class 2604 OID 41041)
-- Name: estados_activos id_estado_activo; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estados_activos ALTER COLUMN id_estado_activo SET DEFAULT nextval('public.estados_activos_id_estado_activo_seq'::regclass);


--
-- TOC entry 4863 (class 2604 OID 40995)
-- Name: generos id_genero; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.generos ALTER COLUMN id_genero SET DEFAULT nextval('public.generos_id_genero_seq'::regclass);


--
-- TOC entry 4884 (class 2604 OID 41190)
-- Name: lonas_variantes id_variante; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lonas_variantes ALTER COLUMN id_variante SET DEFAULT nextval('public.lonas_variantes_id_variante_seq'::regclass);


--
-- TOC entry 4864 (class 2604 OID 41004)
-- Name: modelos_playera id_modelo_playera; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.modelos_playera ALTER COLUMN id_modelo_playera SET DEFAULT nextval('public.modelos_playera_id_modelo_playera_seq'::regclass);


--
-- TOC entry 4878 (class 2604 OID 41126)
-- Name: movimientos_inventario id_movimiento; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movimientos_inventario ALTER COLUMN id_movimiento SET DEFAULT nextval('public.movimientos_inventario_id_movimiento_seq'::regclass);


--
-- TOC entry 4874 (class 2604 OID 41091)
-- Name: playeras_variantes id_variante; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.playeras_variantes ALTER COLUMN id_variante SET DEFAULT nextval('public.playeras_variantes_id_variante_seq'::regclass);


--
-- TOC entry 4873 (class 2604 OID 41081)
-- Name: productos id_producto; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.productos ALTER COLUMN id_producto SET DEFAULT nextval('public.productos_id_producto_seq'::regclass);


--
-- TOC entry 4866 (class 2604 OID 41022)
-- Name: proveedores id_proveedor; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.proveedores ALTER COLUMN id_proveedor SET DEFAULT nextval('public.proveedores_id_proveedor_seq'::regclass);


--
-- TOC entry 4860 (class 2604 OID 40968)
-- Name: roles id_rol; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles ALTER COLUMN id_rol SET DEFAULT nextval('public.roles_id_rol_seq'::regclass);


--
-- TOC entry 4862 (class 2604 OID 40986)
-- Name: tallas id_talla; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tallas ALTER COLUMN id_talla SET DEFAULT nextval('public.tallas_id_talla_seq'::regclass);


--
-- TOC entry 4870 (class 2604 OID 41050)
-- Name: tipos_movimiento id_tipo_movimiento; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tipos_movimiento ALTER COLUMN id_tipo_movimiento SET DEFAULT nextval('public.tipos_movimiento_id_tipo_movimiento_seq'::regclass);


--
-- TOC entry 4865 (class 2604 OID 41013)
-- Name: unidades_medida id_unidad; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.unidades_medida ALTER COLUMN id_unidad SET DEFAULT nextval('public.unidades_medida_id_unidad_seq'::regclass);


--
-- TOC entry 4888 (class 2604 OID 49159)
-- Name: usuario_contactos id_contacto; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuario_contactos ALTER COLUMN id_contacto SET DEFAULT nextval('public.usuario_contactos_id_contacto_seq'::regclass);


--
-- TOC entry 4871 (class 2604 OID 41059)
-- Name: usuarios id_usuario; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuarios ALTER COLUMN id_usuario SET DEFAULT nextval('public.usuarios_id_usuario_seq'::regclass);


--
-- TOC entry 4889 (class 2604 OID 81942)
-- Name: ventas id_venta; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ventas ALTER COLUMN id_venta SET DEFAULT nextval('public.ventas_id_venta_seq'::regclass);


--
-- TOC entry 4882 (class 2604 OID 41176)
-- Name: vinilos_variantes id_variante; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vinilos_variantes ALTER COLUMN id_variante SET DEFAULT nextval('public.vinilos_variantes_id_variante_seq'::regclass);


--
-- TOC entry 5147 (class 0 OID 41153)
-- Dependencies: 248
-- Data for Name: activos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.activos (id_activo, nombre_activo, id_categoria, id_estado_activo, ubicacion, fecha_adquisicion, fecha_fuera_servicio, activo) FROM stdin;
33	Plotter de Impresión (Lona)	1	1	Producción	\N	\N	t
34	Plotter de Corte de Vinil	1	1	Producción	\N	\N	t
35	Plancha Para Estampado de Playeras	1	1	Producción	\N	\N	t
36	CPU Diseñador	2	1	Oficina	\N	\N	t
37	CPU Impresión	2	1	Oficina	\N	\N	t
38	Monitor Diseñador	2	1	Oficina	\N	\N	t
39	Monitor Impresión	2	1	Oficina	\N	\N	t
40	Impresora Epson Negra	2	1	Oficina	\N	\N	t
41	Impresora Epson Blanca	2	1	Oficina	\N	\N	t
42	Plancha Para Gorras	1	1	Producción	\N	\N	t
43	Ojilladora	1	1	Producción	\N	\N	t
44	Pistola de Sellado	1	1	Producción	\N	\N	t
45	Foliadora	1	1	Producción	\N	\N	t
47	Tapete de Corte	3	1	Producción	\N	\N	t
46	Mesa de Trabajo	3	1	Producción	2025-05-19	\N	t
48	cutter	3	1	area de corte	2025-11-19	\N	f
\.


--
-- TOC entry 5133 (class 0 OID 41029)
-- Dependencies: 234
-- Data for Name: categorias_activos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.categorias_activos (id_categoria, nombre_categoria) FROM stdin;
1	Producción
2	Equipo de Cómputo
3	Herramienta
4	Equipos de Oficina
\.


--
-- TOC entry 5121 (class 0 OID 40974)
-- Dependencies: 222
-- Data for Name: colores; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.colores (id_color, nombre_color) FROM stdin;
42	Amarillo
43	Avellana
44	Azul
45	Azul Celeste
46	Azul Cielo
47	Azul Marino
48	Azul Pastel
49	Azul Plumbago
50	Azul Rey
51	Beige
52	Blanco
53	Blanco con Red
54	Café
55	Gris
56	Gris (Oxford)
57	Gris Haspeado
58	Gris(Haspe)
59	Jade
60	Ladrillo
61	Lima
62	Morado
63	Naranja
64	Negra
65	Negra Juvenil
66	Negro
67	Negro/Naranja
68	Oro
69	Roja
70	Rojas
71	Rojo
72	Rosa
73	Rosa Neon
74	Rosa Pastel
75	Turquesa
76	Verde
77	Verde Lima
78	Verde Lima Dportiva
79	Verde Neon
\.


--
-- TOC entry 5159 (class 0 OID 81974)
-- Dependencies: 260
-- Data for Name: compras; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.compras (id_compra, id_usuario, id_proveedor, fecha_compra, total_compra) FROM stdin;
\.


--
-- TOC entry 5161 (class 0 OID 81996)
-- Dependencies: 262
-- Data for Name: detalle_compras; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.detalle_compras (id_detalle, id_compra, id_variante, tipo_producto, cantidad, costo_unitario, subtotal) FROM stdin;
\.


--
-- TOC entry 5157 (class 0 OID 81955)
-- Dependencies: 258
-- Data for Name: detalle_ventas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.detalle_ventas (id_detalle, id_venta, id_variante, tipo_producto, cantidad, precio_unitario, subtotal) FROM stdin;
\.


--
-- TOC entry 5135 (class 0 OID 41038)
-- Dependencies: 236
-- Data for Name: estados_activos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.estados_activos (id_estado_activo, nombre_estado) FROM stdin;
1	Funcionando
2	Mantenimiento
3	Fuera de servicio
4	Sin funcionamiento
\.


--
-- TOC entry 5125 (class 0 OID 40992)
-- Dependencies: 226
-- Data for Name: generos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.generos (id_genero, nombre_genero) FROM stdin;
2	Caballero
3	Campaña
4	Dama
5	Hombre
6	Mujer
\.


--
-- TOC entry 5151 (class 0 OID 41187)
-- Dependencies: 252
-- Data for Name: lonas_variantes; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.lonas_variantes (id_variante, id_producto, tipo_lona, dimensiones, id_color, acabado, stock_actual, stock_minimo, costo_unitario, precio_venta, activo, nombre_lona) FROM stdin;
5	\N	jhg	80x90cm	42	mate	50	0	\N	46.00	t	\N
6	\N	dxdxc	45x45cm	42	brillante	8	0	\N	500.00	t	\N
7	\N	fhfcfhcfh	45x45cm	42	fcmc	4	0	\N	4.00	t	\N
8	52	vgvgv	85x85cm	42	vgvvv	5	0	\N	6.00	t	\N
\.


--
-- TOC entry 5127 (class 0 OID 41001)
-- Dependencies: 228
-- Data for Name: modelos_playera; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.modelos_playera (id_modelo_playera, nombre_modelo) FROM stdin;
14	Playeras Cuello V
15	Playeras Manga Larga
16	Playeras Polo
17	Playeras Polo Deportivas
18	Playeras de
19	Playeras de Tirantes
13	Playeras Estandar
\.


--
-- TOC entry 5145 (class 0 OID 41123)
-- Dependencies: 246
-- Data for Name: movimientos_inventario; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.movimientos_inventario (id_movimiento, id_tipo_movimiento, id_usuario, id_proveedor, id_variante, cantidad, fecha_movimiento, observaciones) FROM stdin;
40	1	12	\N	40	100	2025-11-02 19:07:03.997291	\N
41	1	12	\N	41	12	2025-11-02 20:41:26.55416	\N
42	1	12	\N	42	30	2025-11-02 20:42:17.043921	\N
43	1	12	\N	43	27	2025-11-02 20:43:49.979117	\N
44	1	12	\N	44	6	2025-11-02 20:44:56.593031	\N
45	1	12	\N	45	3	2025-11-02 20:46:06.346901	\N
46	1	12	\N	46	15	2025-11-02 20:47:22.063668	\N
\.


--
-- TOC entry 5143 (class 0 OID 41088)
-- Dependencies: 244
-- Data for Name: playeras_variantes; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.playeras_variantes (id_variante, id_producto, id_color, id_talla, id_genero, id_modelo_playera, stock_actual, stock_minimo, costo_unitario, precio_venta, activo, nombre_variante) FROM stdin;
44	47	64	12	4	13	6	2	50.00	50.00	t	Playera Clasica Dama XL
50	47	44	9	2	13	8	2	50.00	50.00	f	Playera Clasica Caballero
49	47	44	10	2	13	30	5	50.00	50.00	t	Playera Clasica Caballero M
42	47	64	10	2	13	30	10	50.00	50.00	f	Playera Clasica Dama M
45	47	52	9	4	13	7	3	50.00	50.00	f	Playera Clasica Dama 
46	47	52	10	4	13	15	5	50.00	50.00	f	Playera Clasica Dama M
43	47	64	11	4	13	27	9	50.00	50.00	f	Playera Clasica Dama G
40	47	42	10	4	14	500	100	45.00	90.00	f	Playera America
41	47	64	9	4	13	12	3	50.00	50.00	f	Playera Clasica Dama
51	47	71	9	2	18	50	15	50.00	100.00	t	sudadera R
\.


--
-- TOC entry 5141 (class 0 OID 41078)
-- Dependencies: 242
-- Data for Name: productos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.productos (id_producto, tipo_producto) FROM stdin;
47	Playera
48	Camisa
49	Sudadera
50	Accesorio
51	vinilo
52	lona
\.


--
-- TOC entry 5131 (class 0 OID 41019)
-- Dependencies: 232
-- Data for Name: proveedores; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.proveedores (id_proveedor, nombre_proveedor, contacto, activo) FROM stdin;
\.


--
-- TOC entry 5119 (class 0 OID 40965)
-- Dependencies: 220
-- Data for Name: roles; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.roles (id_rol, nombre_rol) FROM stdin;
1	Administrador
2	Usuario
\.


--
-- TOC entry 5123 (class 0 OID 40983)
-- Dependencies: 224
-- Data for Name: tallas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.tallas (id_talla, nombre_talla) FROM stdin;
9	CH
10	M
11	G
12	XL
13	XX
14	38
15	Talla 8
\.


--
-- TOC entry 5137 (class 0 OID 41047)
-- Dependencies: 238
-- Data for Name: tipos_movimiento; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.tipos_movimiento (id_tipo_movimiento, nombre_movimiento) FROM stdin;
1	Ajuste Inicial
2	Entrada por compra
3	Salida por venta
4	Ajuste manual
5	Entrada por compra
6	Salida por venta
7	Ajuste manual
\.


--
-- TOC entry 5129 (class 0 OID 41010)
-- Dependencies: 230
-- Data for Name: unidades_medida; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.unidades_medida (id_unidad, nombre_unidad) FROM stdin;
\.


--
-- TOC entry 5153 (class 0 OID 49156)
-- Dependencies: 254
-- Data for Name: usuario_contactos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.usuario_contactos (id_contacto, id_usuario, tipo_contacto, valor_contacto) FROM stdin;
1	13	Email	abcda@gmail.com
\.


--
-- TOC entry 5139 (class 0 OID 41056)
-- Dependencies: 240
-- Data for Name: usuarios; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.usuarios (id_usuario, nombre, correo, password_hash, id_rol, activo, apellido_paterno, apellido_materno, telefono, foto_perfil, imagen) FROM stdin;
7	Danna	danna@gmail.com	$2y$12$sE4AHCZSIcmnaBbTMq/ANeUnYOJJVQJ1upVezm60JM5.oLx5vB56C	1	t	Rivas	Garcia	1234567891	\N	\N
6	Luis	jose@gmail.com	$2y$12$xDJRwT3v7nLwoKTVn2Jisem25j4bCOhfEDtCPHM0nkzqP6Lf/iQe6	1	t	Cruz	Martinez	5568974520	\N	\N
2	Luis	luis@example.com	$2y$12$V22.KHi70yBaygHOkz2HBu8GQDWsi28YqXd94YvX1tGnDlaeQmWJm	2	f	Tenorio		\N	\N	\N
8	Arturo	artur@gmail.com	$2y$12$WcTOGeM96iFRRYt3GEs5lO.hI.evozaeN14qq1JhACmse1HAHGdMi	1	t	Perez	Martinez	5566889914	\N	\N
9	Panfilo	komek@hotmail.com	$2y$12$DGnvEYMHAo548o19OozZdON9wytPbPzh25p4tTuq0y6qmf/iPqAtW	2	t	Julio	Vega	1245782356	\N	\N
5	Diego	diego@gmail.com	$2y$12$sk4RiiulIvvcF4TLb4zdJeX1IVJHWW853AJyaBcxid.p/gox3SP5y	1	t	Diaz	Perez	4859152675	\N	\N
3	Angel	angel@gmail.com	$2y$12$jZlPEOr2DyGwnHwaSp/YsetcyyCLs709Dnfjea8Mo6YC4oTfFs3Aa	2	f	Tenorio	Trejo	\N	\N	\N
10	Luis	tenorio@gmail.com	$2y$12$PTw6SbRxK.7zj4t7iB3sfuti.vHmNAJfciPDS7iWY2.iLISScg6Bm	1	t	Tenorio	Trejo	5556574830	\N	\N
13	Ramon	ramon@gmail.com	$2y$12$ELMuyULFQuGZPG.xH8k8mudAeTfGl4Bsje6wbtIRFE.5WiLp.Qjqy	1	t	Marquez	Delgado	5582469166	\N	\N
4	Alessa	galessita@gmail.com	$2y$12$m0TOuXj5twqcdIWONOEoR.FUclutgmLP2xEN4JLlMQyA.WSiO4tr2	2	f	Gonzalez		\N	\N	\N
14	Roberto	rona@gmail.com	$2y$12$gTwQWdLjmWhAc37HoyHh8OCr98rRlqsDwUx8GElB2YD5mYILkxLbu	1	t	Juarez	Roña	5555556622	\N	\N
15	Ivan	ivan12@gmail.com	$2y$12$dPNzld9CDzkjZWK4XFAUeuN0Y1ph2g1TD0oGnjaYGuPeWZ.qYHjoe	2	t	Garcia	Manriquez	6677889910	\N	\N
12	Juan	juan@gmail.co	$2y$12$lUKnWSlfOHXI0rDUgRXLM.uu..8HXApoQhM3aehzoat0oE72fCUc.	1	f	Pancracio	Teofilo	5555555555	\N	\N
\.


--
-- TOC entry 5155 (class 0 OID 81939)
-- Dependencies: 256
-- Data for Name: ventas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.ventas (id_venta, id_usuario, fecha_venta, total_venta) FROM stdin;
\.


--
-- TOC entry 5149 (class 0 OID 41173)
-- Dependencies: 250
-- Data for Name: vinilos_variantes; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.vinilos_variantes (id_variante, id_producto, tipo_adhesivo, acabado, dimensiones, stock_actual, precio_venta, activo, id_color) FROM stdin;
26	51	temporal	mate	50x50cm	5	50.00	t	\N
24	51	vjhj	hchcf	45x45cm	4	60.00	f	\N
27	51	permanente	brillante	56x56cm	5	500.00	t	44
\.


--
-- TOC entry 5189 (class 0 OID 0)
-- Dependencies: 247
-- Name: activos_id_activo_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.activos_id_activo_seq', 48, true);


--
-- TOC entry 5190 (class 0 OID 0)
-- Dependencies: 233
-- Name: categorias_activos_id_categoria_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.categorias_activos_id_categoria_seq', 2, true);


--
-- TOC entry 5191 (class 0 OID 0)
-- Dependencies: 221
-- Name: colores_id_color_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.colores_id_color_seq', 79, true);


--
-- TOC entry 5192 (class 0 OID 0)
-- Dependencies: 259
-- Name: compras_id_compra_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.compras_id_compra_seq', 1, false);


--
-- TOC entry 5193 (class 0 OID 0)
-- Dependencies: 261
-- Name: detalle_compras_id_detalle_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.detalle_compras_id_detalle_seq', 1, false);


--
-- TOC entry 5194 (class 0 OID 0)
-- Dependencies: 257
-- Name: detalle_ventas_id_detalle_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.detalle_ventas_id_detalle_seq', 1, false);


--
-- TOC entry 5195 (class 0 OID 0)
-- Dependencies: 235
-- Name: estados_activos_id_estado_activo_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.estados_activos_id_estado_activo_seq', 4, true);


--
-- TOC entry 5196 (class 0 OID 0)
-- Dependencies: 225
-- Name: generos_id_genero_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.generos_id_genero_seq', 6, true);


--
-- TOC entry 5197 (class 0 OID 0)
-- Dependencies: 251
-- Name: lonas_variantes_id_variante_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.lonas_variantes_id_variante_seq', 8, true);


--
-- TOC entry 5198 (class 0 OID 0)
-- Dependencies: 227
-- Name: modelos_playera_id_modelo_playera_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.modelos_playera_id_modelo_playera_seq', 19, true);


--
-- TOC entry 5199 (class 0 OID 0)
-- Dependencies: 245
-- Name: movimientos_inventario_id_movimiento_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.movimientos_inventario_id_movimiento_seq', 46, true);


--
-- TOC entry 5200 (class 0 OID 0)
-- Dependencies: 243
-- Name: playeras_variantes_id_variante_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.playeras_variantes_id_variante_seq', 51, true);


--
-- TOC entry 5201 (class 0 OID 0)
-- Dependencies: 241
-- Name: productos_id_producto_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.productos_id_producto_seq', 52, true);


--
-- TOC entry 5202 (class 0 OID 0)
-- Dependencies: 231
-- Name: proveedores_id_proveedor_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.proveedores_id_proveedor_seq', 1, false);


--
-- TOC entry 5203 (class 0 OID 0)
-- Dependencies: 219
-- Name: roles_id_rol_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.roles_id_rol_seq', 2, true);


--
-- TOC entry 5204 (class 0 OID 0)
-- Dependencies: 223
-- Name: tallas_id_talla_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.tallas_id_talla_seq', 15, true);


--
-- TOC entry 5205 (class 0 OID 0)
-- Dependencies: 237
-- Name: tipos_movimiento_id_tipo_movimiento_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.tipos_movimiento_id_tipo_movimiento_seq', 7, true);


--
-- TOC entry 5206 (class 0 OID 0)
-- Dependencies: 229
-- Name: unidades_medida_id_unidad_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.unidades_medida_id_unidad_seq', 1, false);


--
-- TOC entry 5207 (class 0 OID 0)
-- Dependencies: 253
-- Name: usuario_contactos_id_contacto_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.usuario_contactos_id_contacto_seq', 1, true);


--
-- TOC entry 5208 (class 0 OID 0)
-- Dependencies: 239
-- Name: usuarios_id_usuario_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.usuarios_id_usuario_seq', 15, true);


--
-- TOC entry 5209 (class 0 OID 0)
-- Dependencies: 255
-- Name: ventas_id_venta_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.ventas_id_venta_seq', 1, false);


--
-- TOC entry 5210 (class 0 OID 0)
-- Dependencies: 249
-- Name: vinilos_variantes_id_variante_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vinilos_variantes_id_variante_seq', 27, true);


--
-- TOC entry 4932 (class 2606 OID 41160)
-- Name: activos activos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.activos
    ADD CONSTRAINT activos_pkey PRIMARY KEY (id_activo);


--
-- TOC entry 4912 (class 2606 OID 41036)
-- Name: categorias_activos categorias_activos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.categorias_activos
    ADD CONSTRAINT categorias_activos_pkey PRIMARY KEY (id_categoria);


--
-- TOC entry 4900 (class 2606 OID 40981)
-- Name: colores colores_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.colores
    ADD CONSTRAINT colores_pkey PRIMARY KEY (id_color);


--
-- TOC entry 4946 (class 2606 OID 81984)
-- Name: compras compras_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.compras
    ADD CONSTRAINT compras_pkey PRIMARY KEY (id_compra);


--
-- TOC entry 4918 (class 2606 OID 65544)
-- Name: usuarios correo_unico; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT correo_unico UNIQUE (correo);


--
-- TOC entry 4948 (class 2606 OID 82008)
-- Name: detalle_compras detalle_compras_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detalle_compras
    ADD CONSTRAINT detalle_compras_pkey PRIMARY KEY (id_detalle);


--
-- TOC entry 4944 (class 2606 OID 81967)
-- Name: detalle_ventas detalle_ventas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detalle_ventas
    ADD CONSTRAINT detalle_ventas_pkey PRIMARY KEY (id_detalle);


--
-- TOC entry 4914 (class 2606 OID 41045)
-- Name: estados_activos estados_activos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estados_activos
    ADD CONSTRAINT estados_activos_pkey PRIMARY KEY (id_estado_activo);


--
-- TOC entry 4904 (class 2606 OID 40999)
-- Name: generos generos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.generos
    ADD CONSTRAINT generos_pkey PRIMARY KEY (id_genero);


--
-- TOC entry 4938 (class 2606 OID 41198)
-- Name: lonas_variantes lonas_variantes_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lonas_variantes
    ADD CONSTRAINT lonas_variantes_pkey PRIMARY KEY (id_variante);


--
-- TOC entry 4906 (class 2606 OID 41008)
-- Name: modelos_playera modelos_playera_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.modelos_playera
    ADD CONSTRAINT modelos_playera_pkey PRIMARY KEY (id_modelo_playera);


--
-- TOC entry 4930 (class 2606 OID 41131)
-- Name: movimientos_inventario movimientos_inventario_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movimientos_inventario
    ADD CONSTRAINT movimientos_inventario_pkey PRIMARY KEY (id_movimiento);


--
-- TOC entry 4928 (class 2606 OID 41096)
-- Name: playeras_variantes playeras_variantes_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.playeras_variantes
    ADD CONSTRAINT playeras_variantes_pkey PRIMARY KEY (id_variante);


--
-- TOC entry 4925 (class 2606 OID 41086)
-- Name: productos productos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.productos
    ADD CONSTRAINT productos_pkey PRIMARY KEY (id_producto);


--
-- TOC entry 4910 (class 2606 OID 41027)
-- Name: proveedores proveedores_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.proveedores
    ADD CONSTRAINT proveedores_pkey PRIMARY KEY (id_proveedor);


--
-- TOC entry 4898 (class 2606 OID 40972)
-- Name: roles roles_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_pkey PRIMARY KEY (id_rol);


--
-- TOC entry 4902 (class 2606 OID 40990)
-- Name: tallas tallas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tallas
    ADD CONSTRAINT tallas_pkey PRIMARY KEY (id_talla);


--
-- TOC entry 4916 (class 2606 OID 41054)
-- Name: tipos_movimiento tipos_movimiento_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tipos_movimiento
    ADD CONSTRAINT tipos_movimiento_pkey PRIMARY KEY (id_tipo_movimiento);


--
-- TOC entry 4908 (class 2606 OID 41017)
-- Name: unidades_medida unidades_medida_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.unidades_medida
    ADD CONSTRAINT unidades_medida_pkey PRIMARY KEY (id_unidad);


--
-- TOC entry 4940 (class 2606 OID 49165)
-- Name: usuario_contactos usuario_contactos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuario_contactos
    ADD CONSTRAINT usuario_contactos_pkey PRIMARY KEY (id_contacto);


--
-- TOC entry 4920 (class 2606 OID 65540)
-- Name: usuarios usuarios_correo_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT usuarios_correo_key UNIQUE (correo);


--
-- TOC entry 4922 (class 2606 OID 41069)
-- Name: usuarios usuarios_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT usuarios_pkey PRIMARY KEY (id_usuario);


--
-- TOC entry 4942 (class 2606 OID 81948)
-- Name: ventas ventas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ventas
    ADD CONSTRAINT ventas_pkey PRIMARY KEY (id_venta);


--
-- TOC entry 4935 (class 2606 OID 41180)
-- Name: vinilos_variantes vinilos_variantes_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vinilos_variantes
    ADD CONSTRAINT vinilos_variantes_pkey PRIMARY KEY (id_variante);


--
-- TOC entry 4936 (class 1259 OID 82017)
-- Name: idx_lonas_tipo; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_lonas_tipo ON public.lonas_variantes USING btree (tipo_lona);


--
-- TOC entry 4926 (class 1259 OID 82015)
-- Name: idx_playeras_nombre; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_playeras_nombre ON public.playeras_variantes USING btree (nombre_variante);


--
-- TOC entry 4923 (class 1259 OID 82018)
-- Name: idx_productos_tipo; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_productos_tipo ON public.productos USING btree (tipo_producto);


--
-- TOC entry 4933 (class 1259 OID 82016)
-- Name: idx_vinilos_tipo; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_vinilos_tipo ON public.vinilos_variantes USING btree (tipo_adhesivo);


--
-- TOC entry 4959 (class 2606 OID 41161)
-- Name: activos activos_id_categoria_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.activos
    ADD CONSTRAINT activos_id_categoria_fkey FOREIGN KEY (id_categoria) REFERENCES public.categorias_activos(id_categoria);


--
-- TOC entry 4960 (class 2606 OID 41166)
-- Name: activos activos_id_estado_activo_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.activos
    ADD CONSTRAINT activos_id_estado_activo_fkey FOREIGN KEY (id_estado_activo) REFERENCES public.estados_activos(id_estado_activo);


--
-- TOC entry 4968 (class 2606 OID 81990)
-- Name: compras compras_id_proveedor_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.compras
    ADD CONSTRAINT compras_id_proveedor_fkey FOREIGN KEY (id_proveedor) REFERENCES public.proveedores(id_proveedor);


--
-- TOC entry 4969 (class 2606 OID 81985)
-- Name: compras compras_id_usuario_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.compras
    ADD CONSTRAINT compras_id_usuario_fkey FOREIGN KEY (id_usuario) REFERENCES public.usuarios(id_usuario);


--
-- TOC entry 4970 (class 2606 OID 82009)
-- Name: detalle_compras detalle_compras_id_compra_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detalle_compras
    ADD CONSTRAINT detalle_compras_id_compra_fkey FOREIGN KEY (id_compra) REFERENCES public.compras(id_compra);


--
-- TOC entry 4967 (class 2606 OID 81968)
-- Name: detalle_ventas detalle_ventas_id_venta_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detalle_ventas
    ADD CONSTRAINT detalle_ventas_id_venta_fkey FOREIGN KEY (id_venta) REFERENCES public.ventas(id_venta);


--
-- TOC entry 4963 (class 2606 OID 41204)
-- Name: lonas_variantes lonas_variantes_id_color_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lonas_variantes
    ADD CONSTRAINT lonas_variantes_id_color_fkey FOREIGN KEY (id_color) REFERENCES public.colores(id_color);


--
-- TOC entry 4964 (class 2606 OID 41199)
-- Name: lonas_variantes lonas_variantes_id_producto_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lonas_variantes
    ADD CONSTRAINT lonas_variantes_id_producto_fkey FOREIGN KEY (id_producto) REFERENCES public.productos(id_producto);


--
-- TOC entry 4955 (class 2606 OID 41142)
-- Name: movimientos_inventario movimientos_inventario_id_proveedor_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movimientos_inventario
    ADD CONSTRAINT movimientos_inventario_id_proveedor_fkey FOREIGN KEY (id_proveedor) REFERENCES public.proveedores(id_proveedor);


--
-- TOC entry 4956 (class 2606 OID 41132)
-- Name: movimientos_inventario movimientos_inventario_id_tipo_movimiento_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movimientos_inventario
    ADD CONSTRAINT movimientos_inventario_id_tipo_movimiento_fkey FOREIGN KEY (id_tipo_movimiento) REFERENCES public.tipos_movimiento(id_tipo_movimiento);


--
-- TOC entry 4957 (class 2606 OID 41137)
-- Name: movimientos_inventario movimientos_inventario_id_usuario_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movimientos_inventario
    ADD CONSTRAINT movimientos_inventario_id_usuario_fkey FOREIGN KEY (id_usuario) REFERENCES public.usuarios(id_usuario);


--
-- TOC entry 4958 (class 2606 OID 41147)
-- Name: movimientos_inventario movimientos_inventario_id_variante_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movimientos_inventario
    ADD CONSTRAINT movimientos_inventario_id_variante_fkey FOREIGN KEY (id_variante) REFERENCES public.playeras_variantes(id_variante);


--
-- TOC entry 4950 (class 2606 OID 41102)
-- Name: playeras_variantes playeras_variantes_id_color_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.playeras_variantes
    ADD CONSTRAINT playeras_variantes_id_color_fkey FOREIGN KEY (id_color) REFERENCES public.colores(id_color);


--
-- TOC entry 4951 (class 2606 OID 41112)
-- Name: playeras_variantes playeras_variantes_id_genero_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.playeras_variantes
    ADD CONSTRAINT playeras_variantes_id_genero_fkey FOREIGN KEY (id_genero) REFERENCES public.generos(id_genero);


--
-- TOC entry 4952 (class 2606 OID 41117)
-- Name: playeras_variantes playeras_variantes_id_modelo_playera_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.playeras_variantes
    ADD CONSTRAINT playeras_variantes_id_modelo_playera_fkey FOREIGN KEY (id_modelo_playera) REFERENCES public.modelos_playera(id_modelo_playera);


--
-- TOC entry 4953 (class 2606 OID 41097)
-- Name: playeras_variantes playeras_variantes_id_producto_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.playeras_variantes
    ADD CONSTRAINT playeras_variantes_id_producto_fkey FOREIGN KEY (id_producto) REFERENCES public.productos(id_producto);


--
-- TOC entry 4954 (class 2606 OID 41107)
-- Name: playeras_variantes playeras_variantes_id_talla_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.playeras_variantes
    ADD CONSTRAINT playeras_variantes_id_talla_fkey FOREIGN KEY (id_talla) REFERENCES public.tallas(id_talla);


--
-- TOC entry 4965 (class 2606 OID 49166)
-- Name: usuario_contactos usuario_contactos_id_usuario_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuario_contactos
    ADD CONSTRAINT usuario_contactos_id_usuario_fkey FOREIGN KEY (id_usuario) REFERENCES public.usuarios(id_usuario) ON DELETE CASCADE;


--
-- TOC entry 4949 (class 2606 OID 41072)
-- Name: usuarios usuarios_id_rol_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT usuarios_id_rol_fkey FOREIGN KEY (id_rol) REFERENCES public.roles(id_rol);


--
-- TOC entry 4966 (class 2606 OID 81949)
-- Name: ventas ventas_id_usuario_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ventas
    ADD CONSTRAINT ventas_id_usuario_fkey FOREIGN KEY (id_usuario) REFERENCES public.usuarios(id_usuario);


--
-- TOC entry 4961 (class 2606 OID 73733)
-- Name: vinilos_variantes vinilos_variantes_id_color_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vinilos_variantes
    ADD CONSTRAINT vinilos_variantes_id_color_fkey FOREIGN KEY (id_color) REFERENCES public.colores(id_color);


--
-- TOC entry 4962 (class 2606 OID 41181)
-- Name: vinilos_variantes vinilos_variantes_id_producto_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vinilos_variantes
    ADD CONSTRAINT vinilos_variantes_id_producto_fkey FOREIGN KEY (id_producto) REFERENCES public.productos(id_producto);


-- Completed on 2025-11-20 18:10:46

--
-- PostgreSQL database dump complete
--

\unrestrict bancRvrWFz2wh4DITXGP6bgluDVBYr9iVxa7ndtSKu3iyuHc1E0HWVN0cqqdDER

