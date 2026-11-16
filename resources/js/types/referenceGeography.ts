// PBDIGIT-355 (frontend M1): the page data the read-only Reference Geography explorer receives from
// App\Http\Controllers\ReferenceGeography (developer guides 34, 35). Only fields of the published contract.

export type LabelKind = 'display' | 'display_fallback' | 'source' | 'none'

export interface PlaceLabel {
  value: string | null
  kind: LabelKind
  language: string | null
}

export interface KnownAt {
  position: number
  latestUrl: string
  explorerUrl: string
}

export interface PlaceSummary {
  unitId: string
  label: PlaceLabel
  classifications: Record<string, string>
  url: string
}

export interface RelatedPlace extends PlaceSummary {
  scheme: string
}

export interface SourceName {
  source: string
  language: string
  type: string
  value: string
}

export interface DisplayName {
  value: string
  origin: 'CLDR' | 'PLATFORM_FALLBACK'
  resolvedLocale: string | null
  cldrRelease: string | null
  fallbackLocale: string | null
}

export interface PlaceProfile {
  unitId: string
  validAt: string
  exists: boolean
  label: PlaceLabel
  displayName: DisplayName | null
  sourceNames: SourceName[]
  classifications: Record<string, string>
  identifiers: Record<string, string>
  disputedKinds: string[]
  mergedInto: { unitId: string; url: string } | null
  parents: RelatedPlace[]
  children: RelatedPlace[]
}

interface CommonProps {
  knownAt: KnownAt
  validDate: string
  language: string
}

export interface ExplorerProps extends CommonProps {
  places: PlaceSummary[]
  empty: boolean
}

// PBDIGIT-370 F4.4: a place's own publications (guide 38 §4; ExplorerPageData::placePublications). "Concerns" means
// the place is a SUBJECT of the publication (D-264); never computed in the frontend.
export interface PlacePublication {
  position: number
  kind: 'revision' | 'notice'
  /** a revision's D-90 status as known at the pinned position; null for a notice */
  approvalStatus: string | null
  detailUrl: string
}

export interface PlacePageProps extends CommonProps {
  place: PlaceProfile
  /** newest first, at most 20 */
  publications: PlacePublication[]
  /** true when the place has more publications than listed */
  publicationsMore: boolean
  /** the full publication history at the same position and date */
  publicationsUrl: string
}

// PBDIGIT-370 F4.1: G-M2 search (Session A 2ca91c381; guide 38 §1; ExplorerPageData::search). A match is a
// SUGGESTION of an official place; it never places anyone (D-79).
export type MatchQuality = 'exact' | 'very_high' | 'high' | 'medium' | 'low'

export interface SearchMatch {
  unitId: string
  label: PlaceLabel
  quality: MatchQuality
  matchedOn: 'name' | 'identifier'
  matchedValue: string
  /** a name's "language/type", or an identifier's namespace */
  detail: string
  /** matched through a run of the name's words, not the whole name */
  partial: boolean
  mergedInto: { unitId: string; placeUrl: string } | null
  placeUrl: string
}

// PBDIGIT-370 F4.2: G-M2 publication history (guide 38 §2; ExplorerPageData::entry; PublicationEntry).
export type PublicationKind = 'revision' | 'notice'
export type NoticeKind = 'finding' | 'confirmation' | 'closure'

export interface PublicationSubject {
  unitId: string
  label: PlaceLabel
  placeUrl: string
}

export interface PublicationEntry {
  position: number
  /** as recorded by the backend; shown as received */
  recordedAt: string
  kind: PublicationKind
  /** a notice's kind (D-90); null for a revision */
  noticeKind: NoticeKind | null
  /** a notice's referent */
  concernsPosition: number | null
  /** a revision published as a full-coverage correction of that publication */
  correctsPosition: number | null
  /** the kinds of fact it published (ClaimKind codes, sorted) */
  claimKinds: string[]
  subjects: PublicationSubject[]
  /** canonical null: a reversal */
  merges: { identity: string; canonical: string | null }[]
  detailUrl: string
}

export interface PublicationsPageProps extends CommonProps {
  /** ascending, positions after < p <= knownAt.position */
  entries: PublicationEntry[]
  /** ask again with after = nextAfter; null when this page was not full */
  nextAfter: number | null
}

// PBDIGIT-370 F4.3: one publication and its D-90 approval status (guide 38 §3; ExplorerPageData::publication;
// ApprovalHistory). Status and events are the backend's, as known at knownAt; the page never derives them.
export type ApprovalStatus = 'approved' | 'approval-defective' | 'confirmed' | 'corrected' | 'finding-closed'
export type ApprovalEvent = 'finding' | 'confirmation' | 'closure' | 'correction'

export interface PublicationApproval {
  status: ApprovalStatus
  knownAt: number
  correctedAt: number | null
  /** every finding, its resolution and the correction, in position order */
  events: { position: number; event: ApprovalEvent }[]
}

export interface PublicationPageProps extends CommonProps {
  entry: PublicationEntry
  /** null for a notice */
  approval: PublicationApproval | null
}

export interface SearchPageProps extends CommonProps {
  query: string
  /** best first, as the backend orders them */
  results: SearchMatch[]
}
