<style>
    .book-page-heading {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }
    .book-page-heading .section-heading {
        margin-bottom: 0;
    }
    .book-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }
    @media (max-width: 1120px) {
        .book-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }
    @media (max-width: 760px) {
        .book-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
    }
    @media (max-width: 460px) {
        .book-grid {
            grid-template-columns: 1fr;
        }
    }
    .book-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        box-shadow: 0 2px 10px rgba(15, 23, 42, .05);
    }
    [data-theme="dark"] .book-card {
        box-shadow: 0 4px 16px rgba(0, 0, 0, .28);
    }
    .book-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(15, 23, 42, .12);
        border-color: var(--red);
    }
    [data-theme="dark"] .book-card:hover {
        box-shadow: 0 14px 30px rgba(0, 0, 0, .42);
    }
    .book-cover-wrap {
        position: relative;
        aspect-ratio: 3 / 4;
        background: var(--surface-soft);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
        overflow: hidden;
        border-bottom: 1px solid var(--line);
    }
    .book-cover-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 6px;
        filter: drop-shadow(0 8px 16px rgba(15, 23, 42, .18));
        transition: transform .28s ease;
    }
    .book-card:hover .book-cover-img {
        transform: scale(1.04);
    }
    .book-body {
        padding: 16px;
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 8px;
    }
    .book-cat-pill {
        display: inline-flex;
        align-self: flex-start;
        font-size: .7rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 999px;
        background: var(--blue-pale);
        color: var(--blue-deep);
    }
    .book-title {
        font-size: .95rem;
        font-weight: 700;
        line-height: 1.45;
        color: var(--ink);
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 4.1em;
    }
    .book-title a {
        color: inherit;
        text-decoration: none;
    }
    .book-title a:hover {
        color: var(--red);
    }
    .book-footer {
        margin-top: auto;
        padding-top: 12px;
        border-top: 1px dashed var(--line);
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .book-price-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 8px;
    }
    .book-price-label {
        font-size: .72rem;
        color: var(--muted);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: .04em;
    }
    .book-price {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--red);
    }
    .book-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        padding: 9px 14px;
        border-radius: 10px;
        font-size: .82rem;
        font-weight: 600;
        text-decoration: none;
        background: var(--blue);
        color: #fff;
        transition: filter .18s ease, transform .18s ease;
    }
    [data-theme="dark"] .book-cta {
        color: #09131f;
        font-weight: 700;
    }
    .book-cta:hover {
        filter: brightness(1.08);
        color: #fff;
    }
    [data-theme="dark"] .book-cta:hover {
        color: #09131f;
    }
    .book-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: .84rem;
        color: var(--muted);
        margin-bottom: 18px;
    }
    .book-breadcrumb a {
        color: var(--blue);
        text-decoration: none;
        font-weight: 500;
    }
    .book-breadcrumb a:hover {
        text-decoration: underline;
    }
    .book-detail-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 20px;
        padding: 28px;
        display: grid;
        grid-template-columns: minmax(240px, 320px) minmax(0, 1fr);
        gap: 32px;
        align-items: start;
        box-shadow: 0 4px 20px rgba(15, 23, 42, .05);
    }
    [data-theme="dark"] .book-detail-card {
        box-shadow: 0 8px 26px rgba(0, 0, 0, .32);
    }
    @media (max-width: 820px) {
        .book-detail-card {
            grid-template-columns: 1fr;
            padding: 20px;
            gap: 22px;
        }
    }
    .book-detail-cover-box {
        background: var(--surface-soft);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        aspect-ratio: 3 / 4;
    }
    .book-detail-cover-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 8px;
        filter: drop-shadow(0 12px 24px rgba(15, 23, 42, .22));
    }
    .book-detail-title {
        font-size: clamp(1.35rem, 2.4vw, 1.85rem);
        font-weight: 800;
        line-height: 1.3;
        color: var(--ink);
        margin: 10px 0 14px;
    }
    .book-detail-price-box {
        display: inline-flex;
        align-items: baseline;
        gap: 12px;
        padding: 12px 18px;
        border-radius: 14px;
        background: var(--red-pale);
        border: 1px solid var(--red);
        margin-bottom: 20px;
    }
    .book-detail-price-box .book-price {
        font-size: 1.45rem;
    }
    .book-specs-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 22px;
        font-size: .9rem;
    }
    .book-specs-table tr {
        border-bottom: 1px solid var(--line);
    }
    .book-specs-table th {
        text-align: left;
        padding: 10px 12px 10px 0;
        color: var(--muted);
        font-weight: 600;
        width: 190px;
        vertical-align: top;
    }
    .book-specs-table td {
        padding: 10px 0;
        color: var(--ink);
        font-weight: 500;
    }
    @media (max-width: 540px) {
        .book-specs-table th {
            width: 130px;
        }
    }
    .book-detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }
    .book-synopsis-card {
        margin-top: 24px;
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 20px;
        padding: 26px 28px;
        box-shadow: 0 2px 12px rgba(15, 23, 42, .04);
    }
    [data-theme="dark"] .book-synopsis-card {
        box-shadow: 0 6px 20px rgba(0, 0, 0, .26);
    }
    .book-synopsis-card h3 {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 14px;
    }
    .book-synopsis-card p {
        color: var(--ink);
        opacity: .9;
        line-height: 1.75;
        margin-bottom: 12px;
        font-size: .94rem;
    }
    .book-synopsis-card p:last-child {
        margin-bottom: 0;
    }
    .book-related-wrap {
        margin-top: 38px;
    }
    .book-related-wrap h3 {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--ink);
        margin-bottom: 16px;
    }
</style>
