'use server';

import { revalidatePath } from 'next/cache';
import { db, agora } from './db';
import { moverEstagio, avancarPorVolume, type Origem } from './funil';

/** Simula a chegada de uma mensagem do lead pelo WhatsApp. */
export async function receberMensagem(contatoId: number, texto: string) {
  const d = db();
  d.prepare(
    'INSERT INTO mensagens (contato_id, texto, do_contato, autor, criada_em) VALUES (?, ?, 1, ?, ?)',
  ).run(contatoId, texto, 'lead', agora());
  d.prepare('UPDATE contatos SET ultima_mensagem_em = ?, conversa_resolvida = 0 WHERE id = ?')
    .run(agora(), contatoId);

  avancarPorVolume(contatoId);
  revalidatePath('/', 'layout');
}

/** Resposta enviada pela plataforma — IA ou atendente humano. */
export async function responder(contatoId: number, texto: string, autor: 'ia' | 'humano' = 'ia') {
  const d = db();
  d.prepare(
    'INSERT INTO mensagens (contato_id, texto, do_contato, autor, criada_em) VALUES (?, ?, 0, ?, ?)',
  ).run(contatoId, texto, autor, agora());
  revalidatePath('/', 'layout');
}

export async function moverContato(contatoId: number, destino: number, origem: Origem = 'humano') {
  const r = moverEstagio(contatoId, destino, 'Movido pelo painel', origem);
  revalidatePath('/', 'layout');
  return r;
}

/** Atribuir o contato a um humano silencia a IA nesta conversa. */
export async function alternarAtendente(contatoId: number) {
  const d = db();
  const c = d.prepare('SELECT atendente FROM contatos WHERE id = ?').get(contatoId) as
    | { atendente: string | null }
    | undefined;
  if (!c) return;
  d.prepare('UPDATE contatos SET atendente = ? WHERE id = ?')
    .run(c.atendente ? null : 'Everton', contatoId);
  revalidatePath('/', 'layout');
}

export async function reiniciarDemonstracao() {
  const d = db();
  d.exec('DELETE FROM contatos; DELETE FROM tags; DELETE FROM historico_funil;');
  revalidatePath('/', 'layout');
}
