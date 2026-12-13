import org.scalajs.linker.interface.ModuleKind

ThisBuild / scalaVersion := "3.3.4"
ThisBuild / organization := "com.kopikirlah"
ThisBuild / version      := "1.0.0"

lazy val root = (project in file("."))
  .enablePlugins(ScalaJSPlugin)
  .settings(
    name := "kopikirlah-scalajs",
    scalaJSUseMainModuleInitializer := false,
    scalaJSLinkerConfig ~= {
      _.withModuleKind(ModuleKind.ESModule)
    },
    Compile / fastLinkJS / scalaJSLinkerOutputDirectory :=
      baseDirectory.value / ".." / "resources" / "js" / "scala",
    Compile / fullLinkJS / scalaJSLinkerOutputDirectory :=
      baseDirectory.value / ".." / "resources" / "js" / "scala",
    scalacOptions ++= Seq(
      "-deprecation",
      "-feature",
      "-unchecked"
    )
  )
