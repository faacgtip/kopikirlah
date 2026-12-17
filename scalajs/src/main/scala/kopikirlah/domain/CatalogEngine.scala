package kopikirlah.domain

/** Pure functional engine untuk filtering dan sorting katalog produk. */
object CatalogEngine:

  type Predicate = CatalogProduct => Boolean

  private def matchesQuery(rawQuery: String): Predicate =
    val q = rawQuery.trim.toLowerCase
    if q.isEmpty then _ => true
    else p =>
      p.name.toLowerCase.contains(q) ||
      p.origin.toLowerCase.contains(q) ||
      p.description.toLowerCase.contains(q) ||
      p.regionName.toLowerCase.contains(q)

  private def matchesOrigin(origin: String): Predicate =
    val target = origin.trim
    if target.isEmpty then _ => true
    else _.origin.equalsIgnoreCase(target)

  private def matchesRegion(regionId: Option[Int]): Predicate =
    regionId match
      case None     => _ => true
      case Some(id) => _.regionId.contains(id)

  private def matchesGrade(grade: String): Predicate =
    val target = grade.trim
    if target.isEmpty then _ => true
    else _.grade.equalsIgnoreCase(target)

  private def matchesRoast(roast: String): Predicate =
    val target = roast.trim
    if target.isEmpty then _ => true
    else _.roastLevel.equalsIgnoreCase(target)

  /** Menggabungkan beberapa predikat secara deklaratif menggunakan foldLeft. */
  private def combineAll(predicates: List[Predicate]): Predicate =
    predicates.foldLeft[Predicate](_ => true)((acc, pred) => p => acc(p) && pred(p))

  private def applySort(sort: SortOption)(items: List[CatalogProduct]): List[CatalogProduct] =
    sort match
      case SortOption.CuppingDesc => items.sortBy(p => (-p.cuppingScore, p.name))
      case SortOption.PriceAsc    => items.sortBy(p => (p.price, p.name))
      case SortOption.PriceDesc   => items.sortBy(p => (-p.price, p.name))
      case SortOption.NameAsc     => items.sortBy(_.name.toLowerCase)

  /** Function composition: filterProducts andThen sortProducts. */
  def filterAndSort(products: List[CatalogProduct], criteria: CatalogFilter): List[CatalogProduct] =
    val combinedPredicate = combineAll(
      List(
        matchesQuery(criteria.query),
        matchesOrigin(criteria.origin),
        matchesRegion(criteria.regionId),
        matchesGrade(criteria.grade),
        matchesRoast(criteria.roastLevel)
      )
    )
    val filterStep: List[CatalogProduct] => List[CatalogProduct] = _.filter(combinedPredicate)
    val sortStep: List[CatalogProduct] => List[CatalogProduct]   = applySort(criteria.sort)
    (filterStep andThen sortStep)(products)
