import { DatabaseSync } from 'node:sqlite';
import path from 'node:path';
import fs from 'node:fs';
import { semearSeVazio } from './seed';

// Banco local em arquivo. Trocar por Postgres na hora de subir para produção
// não muda nada acima desta camada — só este arquivo.
const PASTA = path.join(process.cwd(), 'data');
const CAMINHO = path.join(PASTA, 'liberty.db');

let _db: DatabaseSync | null = null;

export function db(): DatabaseSync {
  if (_db) return _db;
  // Git não versiona pasta vazia: num clone novo ou num servidor recém-criado
  // este diretório não existe, e abrir o banco falharia.
  fs.mkdirSync(PASTA, { recursive: true });
  _db = new DatabaseSync(CAMINHO);
  _db.exec('PRAGMA journal_mode = WAL;');
  _db.exec('PRAGMA foreign_keys = ON;');
  criarEsquema(_db);
  semearSeVazio(_db);
  return _db;
}

function criarEsquema(d: DatabaseSync) {
  d.exec(`
    CREATE TABLE IF NOT EXISTS contatos (
      id                INTEGER PRIMARY KEY AUTOINCREMENT,
      nome              TEXT    NOT NULL,
      telefone          TEXT    NOT NULL UNIQUE,
      cidade            TEXT,
      estagio           INTEGER NOT NULL DEFAULT 1,
      score             INTEGER NOT NULL DEFAULT 0,
      -- Espelha o par active_followup / resolved_chat da Liberty original,
      -- mas com o encerramento de ciclo que lá nunca acontecia.
      followup_ativo    INTEGER NOT NULL DEFAULT 1,
      conversa_resolvida INTEGER NOT NULL DEFAULT 0,
      -- Preenchido = humano assumiu = IA silenciada nesta conversa.
      atendente         TEXT,
      criado_em         TEXT    NOT NULL,
      ultima_mensagem_em TEXT
    );

    CREATE TABLE IF NOT EXISTS mensagens (
      id          INTEGER PRIMARY KEY AUTOINCREMENT,
      contato_id  INTEGER NOT NULL REFERENCES contatos(id) ON DELETE CASCADE,
      texto       TEXT    NOT NULL,
      -- 1 = escrita pelo lead, 0 = enviada pela plataforma
      do_contato  INTEGER NOT NULL,
      autor       TEXT    NOT NULL DEFAULT 'ia',
      criada_em   TEXT    NOT NULL
    );
    CREATE INDEX IF NOT EXISTS idx_msg_contato ON mensagens(contato_id, criada_em);

    CREATE TABLE IF NOT EXISTS historico_funil (
      id           INTEGER PRIMARY KEY AUTOINCREMENT,
      contato_id   INTEGER NOT NULL REFERENCES contatos(id) ON DELETE CASCADE,
      de_estagio   INTEGER,
      para_estagio INTEGER NOT NULL,
      motivo       TEXT    NOT NULL,
      origem       TEXT    NOT NULL,
      criado_em    TEXT    NOT NULL
    );
    CREATE INDEX IF NOT EXISTS idx_hist_contato ON historico_funil(contato_id, criado_em);

    CREATE TABLE IF NOT EXISTS tags (
      id    INTEGER PRIMARY KEY AUTOINCREMENT,
      nome  TEXT NOT NULL UNIQUE,
      tipo  TEXT NOT NULL
    );

    CREATE TABLE IF NOT EXISTS contato_tags (
      contato_id INTEGER NOT NULL REFERENCES contatos(id) ON DELETE CASCADE,
      tag_id     INTEGER NOT NULL REFERENCES tags(id) ON DELETE CASCADE,
      PRIMARY KEY (contato_id, tag_id)
    );

    CREATE TABLE IF NOT EXISTS agendamentos (
      id         INTEGER PRIMARY KEY AUTOINCREMENT,
      contato_id INTEGER NOT NULL REFERENCES contatos(id) ON DELETE CASCADE,
      inicio     TEXT    NOT NULL,
      modalidade TEXT    NOT NULL,
      situacao   TEXT    NOT NULL DEFAULT 'marcado',
      criado_em  TEXT    NOT NULL
    );
  `);
}

export function agora(): string {
  return new Date().toISOString();
}
