# Main-tree status, before and after M-1 (summary only)

The full `git status --porcelain` listings name other sessions' files, so they are not committed (review M1R-10). They stay in the session scratch area.

| Listing | Entries | SHA-256 |
|---|---|---|
| before (worktree creation) | 83 | `8c2cc9d0c1460bd89b47926898278251164f5f2f3f3bb138849fdf1642d3906d` |
| after (post-change regression) | 83 | `8c2cc9d0c1460bd89b47926898278251164f5f2f3f3bb138849fdf1642d3906d` |

The two hashes are equal: the main tree's status was byte-identical (`cmp`). Main-tree HEAD `d1726a8da` before and after.
