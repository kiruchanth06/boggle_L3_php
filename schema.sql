--
-- PostgreSQL database dump
--

\restrict 3uWJeMt7UfiOO3bJwSQeuIKyeCZdIQAtxCgrag20ISwqyLb7EIu2YBgNzMmcOzC

-- Dumped from database version 18.7 (Ubuntu 18.7-0ubuntu0.26.04.1)
-- Dumped by pg_dump version 18.7 (Ubuntu 18.7-0ubuntu0.26.04.1)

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

--
-- Name: afficher_partie(integer); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.afficher_partie(p_id integer) RETURNS TABLE(partie_id integer, grille jsonb, joueurs jsonb, scores jsonb)
    LANGUAGE sql
    AS $$
  SELECT p.id, p.donnees->'grille', p.donnees->'joueurs', p.donnees->'scores'
  FROM partie p WHERE p.id = p_id;
$$;


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: partie; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.partie (
    id integer NOT NULL,
    jouee_le timestamp without time zone DEFAULT now() NOT NULL,
    donnees jsonb NOT NULL
);


--
-- Name: partie_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.partie_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: partie_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.partie_id_seq OWNED BY public.partie.id;


--
-- Name: reinitialisation_mdp; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.reinitialisation_mdp (
    id integer NOT NULL,
    utilisateur_id integer NOT NULL,
    token_hash character(64) NOT NULL,
    expire_le timestamp without time zone NOT NULL,
    utilise boolean DEFAULT false NOT NULL
);


--
-- Name: reinitialisation_mdp_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.reinitialisation_mdp_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: reinitialisation_mdp_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.reinitialisation_mdp_id_seq OWNED BY public.reinitialisation_mdp.id;


--
-- Name: utilisateur; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.utilisateur (
    id integer NOT NULL,
    pseudo character varying(30) NOT NULL,
    email character varying(255) NOT NULL,
    mot_de_passe_hash text NOT NULL,
    cree_le timestamp without time zone DEFAULT now() NOT NULL
);


--
-- Name: utilisateur_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.utilisateur_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: utilisateur_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.utilisateur_id_seq OWNED BY public.utilisateur.id;


--
-- Name: partie id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.partie ALTER COLUMN id SET DEFAULT nextval('public.partie_id_seq'::regclass);


--
-- Name: reinitialisation_mdp id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reinitialisation_mdp ALTER COLUMN id SET DEFAULT nextval('public.reinitialisation_mdp_id_seq'::regclass);


--
-- Name: utilisateur id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.utilisateur ALTER COLUMN id SET DEFAULT nextval('public.utilisateur_id_seq'::regclass);


--
-- Name: partie partie_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.partie
    ADD CONSTRAINT partie_pkey PRIMARY KEY (id);


--
-- Name: reinitialisation_mdp reinitialisation_mdp_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reinitialisation_mdp
    ADD CONSTRAINT reinitialisation_mdp_pkey PRIMARY KEY (id);


--
-- Name: reinitialisation_mdp reinitialisation_mdp_token_hash_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reinitialisation_mdp
    ADD CONSTRAINT reinitialisation_mdp_token_hash_key UNIQUE (token_hash);


--
-- Name: utilisateur utilisateur_email_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.utilisateur
    ADD CONSTRAINT utilisateur_email_key UNIQUE (email);


--
-- Name: utilisateur utilisateur_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.utilisateur
    ADD CONSTRAINT utilisateur_pkey PRIMARY KEY (id);


--
-- Name: utilisateur utilisateur_pseudo_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.utilisateur
    ADD CONSTRAINT utilisateur_pseudo_key UNIQUE (pseudo);


--
-- Name: idx_partie_donnees; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_partie_donnees ON public.partie USING gin (donnees jsonb_path_ops);


--
-- Name: idx_utilisateur_email_lower; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX idx_utilisateur_email_lower ON public.utilisateur USING btree (lower((email)::text));


--
-- Name: idx_utilisateur_pseudo_lower; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX idx_utilisateur_pseudo_lower ON public.utilisateur USING btree (lower((pseudo)::text));


--
-- Name: reinitialisation_mdp reinitialisation_mdp_utilisateur_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reinitialisation_mdp
    ADD CONSTRAINT reinitialisation_mdp_utilisateur_id_fkey FOREIGN KEY (utilisateur_id) REFERENCES public.utilisateur(id) ON DELETE CASCADE;


--
-- PostgreSQL database dump complete
--

\unrestrict 3uWJeMt7UfiOO3bJwSQeuIKyeCZdIQAtxCgrag20ISwqyLb7EIu2YBgNzMmcOzC

