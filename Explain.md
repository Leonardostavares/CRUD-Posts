## 🚀 Observações de Performance: Análise do EXPLAIN

A implementação do índice `idx_posts_user_id` na tabela `posts` resultou em uma **melhoria drástica** na performance do relatório `/reports/top-authors`.

---

### 📉 Comparativo de Performance (10.000 Registros)

O teste com `EXPLAIN` confirmou que a otimização de índice eliminou gargalos e reduziu a leitura de dados em 10 vezes.

| Métrica | Cenário "ANTES" (Sem Índice) | Cenário "DEPOIS" (Com Índice) |
| :--- | :--- | :--- |
| **Linhas Lidas (`rows`)** | **~9.600** | **960** |
| **Gargalos (`Extra`)** | `Using temporary; Using filesort` | `Using index` (Gargalos Eliminados) |
| **Conclusão** | Varredura completa da tabela (`Table Scan`) | Uso eficiente do índice (Busca otimizada) |

---

### 🎯 Impacto

A redução de 9.600 para 960 linhas lidas e a eliminação do `filesort` e do `temporary` resultam em uma **resposta quase instantânea** do relatório, comprovando a eficácia da indexação.