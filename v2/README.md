# Liberty v2 — núcleo

Reconstrução do núcleo da Liberty a partir do processo extraído do sistema
original. Não é uma migração de código: só as **regras** foram reaproveitadas.

## Rodar

```bash
npm install
npm run dev        # http://localhost:3000
```

Requer Node 22+. O banco é SQLite (`node:sqlite`, embutido no Node — nada para
compilar) e é criado e populado automaticamente na primeira execução.

## O que já existe

| Tela | O que faz |
|---|---|
| **Funil** | Quadro com os 7 estágios. Cada coluna indica quem move o card. |
| **Conversas** | Caixa de entrada, thread e ficha do lead com trilha no funil. |
| **Follow-up** | Quem está na régua, há quanto tempo em silêncio e qual o próximo degrau. |

## As regras do processo

Estão todas em `src/lib/funil.ts`, num lugar só:

- **Avanço monotônico** — IA e rotinas nunca regridem um lead. Só um humano pode.
- **Automático por volume** — na segunda mensagem do lead, o card sobe de
  *Mensagens* para *Conversas*.
- **Histórico sempre** — toda transição grava origem, motivo e horário.
- **Efeitos colaterais centralizados** — agendar tira o lead da régua, no-show
  devolve. No original isso vivia espalhado por quatro pontos diferentes.
- **Ciclo de follow-up encerra** — corrigindo o defeito do original, onde o
  ciclo nunca fechava e cada template só era enviado uma vez na vida do lead.

## O que ainda não existe

O canal (WhatsApp), o cérebro (IA) e a agenda (Google) dependem de contas
externas. A camada de dados e as regras já estão prontas para recebê-los —
o simulador de mensagens na tela de conversa ocupa hoje o lugar do WhatsApp.
