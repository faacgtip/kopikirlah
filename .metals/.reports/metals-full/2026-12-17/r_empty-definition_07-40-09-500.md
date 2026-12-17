error id: file:///C:/laragon/www/kopikirlah-main%20(8)/kopikirlah-main/scalajs/src/main/scala/kopikirlah/Exports.scala:scalajs.
file:///C:/laragon/www/kopikirlah-main%20(8)/kopikirlah-main/scalajs/src/main/scala/kopikirlah/Exports.scala
empty definition using pc, found symbol in pc: 
empty definition using semanticdb
empty definition using fallback
non-local guesses:
	 -kopikirlah/domain/scala/scalajs.
	 -scala/scalajs.
	 -scala/Predef.scala.scalajs.
offset: 85
uri: file:///C:/laragon/www/kopikirlah-main%20(8)/kopikirlah-main/scalajs/src/main/scala/kopikirlah/Exports.scala
text:
```scala
package kopikirlah

import kopikirlah.domain.*
import scala.scalajs.js
import scala.s@@calajs.js.annotation.JSExportTopLevel


object Exports:

  private def strField(obj: js.Dynamic, key: String, default: String = ""): String =
    val v = obj.selectDynamic(key)
    if js.isUndefined(v) || v == null then default else v.toString

  private def intField(obj: js.Dynamic, key: String, default: Int = 0): Int =
    val v = obj.selectDynamic(key)
    if js.isUndefined(v) || v == null then default
    else v.toString.toDoubleOption.map(_.toInt).getOrElse(default)

  private def optIntField(obj: js.Dynamic, key: String): Option[Int] =
    val v = obj.selectDynamic(key)
    if js.isUndefined(v) || v == null || v.toString.trim.isEmpty then None
    else v.toString.toDoubleOption.map(_.toInt)

  private def longField(obj: js.Dynamic, key: String, default: Long = 0L): Long =
    val v = obj.selectDynamic(key)
    if js.isUndefined(v) || v == null then default
    else v.toString.toDoubleOption.map(_.toLong).getOrElse(default)

  private def doubleField(obj: js.Dynamic, key: String, default: Double = 0.0): Double =
    val v = obj.selectDynamic(key)
    if js.isUndefined(v) || v == null then default
    else v.toString.toDoubleOption.getOrElse(default)

  private def boolField(obj: js.Dynamic, key: String, default: Boolean = false): Boolean =
    val v = obj.selectDynamic(key)
    if js.isUndefined(v) || v == null then default
    else v.asInstanceOf[Boolean]

  @JSExportTopLevel("filterCatalogJson")
  def filterCatalogJson(productsJson: String, criteriaJson: String): String =
    val rawProducts = js.JSON.parse(productsJson).asInstanceOf[js.Array[js.Dynamic]]
    val rawCriteria = js.JSON.parse(criteriaJson)

    val products: List[CatalogProduct] = rawProducts.toList.map { p =>
      CatalogProduct(
        id = intField(p, "id"),
        code = strField(p, "code"),
        name = strField(p, "name"),
        origin = strField(p, "origin"),
        regionId = optIntField(p, "region_id"),
        regionName = strField(p, "region_name"),
        province = strField(p, "province"),
        coffeeType = strField(p, "coffee_type"),
        grade = strField(p, "grade"),
        roastLevel = strField(p, "roast_level"),
        sizeGram = intField(p, "size_gram"),
        price = longField(p, "price"),
        stock = intField(p, "stock"),
        cuppingScore = doubleField(p, "cupping_score", 80.0),
        description = strField(p, "description"),
        imageUrl = strField(p, "image_url"),
        detailUrl = strField(p, "detail_url"),
        hasIg = boolField(p, "has_ig"),
        idgNumber = strField(p, "idg_number")
      )
    }

    val criteria = CatalogFilter(
      query = strField(rawCriteria, "q"),
      origin = strField(rawCriteria, "origin"),
      regionId = optIntField(rawCriteria, "region_id"),
      grade = strField(rawCriteria, "grade"),
      roastLevel = strField(rawCriteria, "roast"),
      sort = SortOption.fromString(strField(rawCriteria, "sort", "cupping_desc"))
    )

    val filtered = CatalogEngine.filterAndSort(products, criteria)
    val jsOut = js.Array(filtered.map { p =>
      js.Dynamic.literal(
        id = p.id,
        code = p.code,
        name = p.name,
        origin = p.origin,
        region_name = p.regionName,
        province = p.province,
        coffee_type = p.coffeeType,
        grade = p.grade,
        roast_level = p.roastLevel,
        size_gram = p.sizeGram,
        price = p.price.toDouble,
        price_formatted = CartCalculator.formatRupiah(p.price),
        stock = p.stock,
        cupping_score = p.cuppingScore,
        description = p.description,
        image_url = p.imageUrl,
        detail_url = p.detailUrl,
        has_ig = p.hasIg,
        idg_number = p.idgNumber
      )
    }*)
    js.JSON.stringify(jsOut)

  @JSExportTopLevel("calculateCartJson")
  def calculateCartJson(payloadJson: String): String =
    val raw = js.JSON.parse(payloadJson)

    val items = raw.selectDynamic("items").asInstanceOf[js.Array[js.Dynamic]].toList.map { it =>
      CartItem(
        productId = intField(it, "product_id"),
        name = strField(it, "name"),
        price = longField(it, "price"),
        qty = intField(it, "qty"),
        weightGram = intField(it, "weight")
      )
    }

    val coupons = raw.selectDynamic("coupons").asInstanceOf[js.Array[js.Dynamic]].toList.map { c =>
      val cType =
        if strField(c, "type").equalsIgnoreCase("percentage") then CouponType.Percentage
        else CouponType.Flat
      CouponRule(
        code = strField(c, "code"),
        couponType = cType,
        value = doubleField(c, "value"),
        minPurchase = longField(c, "min_purchase"),
        description = strField(c, "description")
      )
    }

    val couponCode        = strField(raw, "coupon_code")
    val shippingRatePerKg = longField(raw, "shipping_rate_per_kg", 15000L)

    val summary = CartCalculator.calculateSummary(items, couponCode, coupons, shippingRatePerKg)

    val result = js.Dynamic.literal(
      subtotal = summary.subtotal.toDouble,
      subtotal_formatted = CartCalculator.formatRupiah(summary.subtotal),
      discount = summary.discount.toDouble,
      discount_formatted = CartCalculator.formatRupiah(summary.discount),
      coupon_message = summary.couponMessage.getOrElse(""),
      coupon_error = summary.couponError.getOrElse(""),
      total_weight_gram = summary.totalWeightGram,
      total_weight_kg = summary.totalWeightGram / 1000.0,
      shipping_cost = summary.shippingCost.toDouble,
      shipping_cost_formatted = CartCalculator.formatRupiah(summary.shippingCost),
      tax_amount = summary.taxAmount.toDouble,
      tax_amount_formatted = CartCalculator.formatRupiah(summary.taxAmount),
      grand_total = summary.grandTotal.toDouble,
      grand_total_formatted = CartCalculator.formatRupiah(summary.grandTotal)
    )
    js.JSON.stringify(result)

  @JSExportTopLevel("evaluateCuppingJson")
  def evaluateCuppingJson(scoresJson: String): String =
    val raw = js.JSON.parse(scoresJson)
    val validated = CuppingEvaluator.validateScores(
      aroma = doubleField(raw, "aroma"),
      flavor = doubleField(raw, "flavor"),
      aftertaste = doubleField(raw, "aftertaste"),
      acidity = doubleField(raw, "acidity"),
      body = doubleField(raw, "body"),
      balance = doubleField(raw, "balance")
    )

    val out = validated.map(CuppingEvaluator.evaluate) match
      case Right(eval) =>
        js.Dynamic.literal(
          ok = true,
          total_score = eval.totalScore,
          grade = eval.grade.label,
          standard_note = eval.grade.standardNote,
          strongest_attribute = eval.strongestAttribute,
          error = ""
        )
      case Left(errMsg) =>
        js.Dynamic.literal(
          ok = false,
          total_score = 0.0,
          grade = "-",
          standard_note = "",
          strongest_attribute = "-",
          error = errMsg
        )

    js.JSON.stringify(out)

```


#### Short summary: 

empty definition using pc, found symbol in pc: 