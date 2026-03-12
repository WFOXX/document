#一、基本指令

FROM `<image>[:<tag>]`
---
> * 指定基础镜像，所有后续指令将基于该镜像进行构建。
> * 可以从 Docker Hub 或其他公共/私有镜像仓库中获取。
> * 例子: `FROM ubuntu:20.04`

MAINTAINER `<name>`
---
> * 用来指定镜像的维护者信息。
> * (请注意，虽然这个指令仍然受支持，但它已经被推荐使用 LABEL 指令替代。)

LABEL `<key>=<value> [<key>=<value> ...]`
---
> * 添加元数据到镜像，如版本、维护者信息等。
> * 例子: `LABEL maintainer="example@example.com" version="1.0"`

#二、文件系统操作

COPY `<source> <destination>`
---
> * 将文件或目录从构建环境复制到镜像中。
> * 例子: `COPY . /app`

ADD `<source> <destination>`
---
> * 功能类似于 COPY，但同时支持提取 tar 压缩包，并支持 URL。
> * 不过一般推荐用 COPY，因为它更透明。

#三、环境设置

ENV `<key>=<value>`
---
> * 设置环境变量，这些变量在构建镜像和运行容器时可以访问。
> * 例子: `ENV PATH="/app/bin:${PATH}"`

#四、运行命令和脚本

RUN `<command>`
---
> * 在镜像构建过程中运行命令，一个 RUN 指令会创建一个新的镜像层。
> * 支持 shell 格式以及 exec 格式。
> * 例子: `RUN apt-get update && apt-get install -y nginx`

CMD `["executable","param1","param2"]`
---
> * 指定容器启动时要运行的命令及其参数。
> * 只会生效于最后指定的 CMD。
> * 例子: `CMD ["nginx", "-g", "daemon off;"]`

ENTRYPOINT `["executable", "param1", "param2"]`
---
> * 配置容器启动时运行的主程序，可以与 CMD 配合传递参数。
> * 不易被重写，适合设置不可变的主进程。

#五、网络和端口

EXPOSE `<port>[/<protocol>]`
---
> * 声明容器将监听的端口。
> * 用作文档说明；在启动容器时需要 -p 或 -P 选项来实际暴露端口。

#六、其他指令

WORKDIR `/path/to/directory`
---
> * 设置工作目录，后续的 RUN, CMD, ENTRYPOINT, COPY, 和 ADD 都会在此目录下执行。
> * 例子: `WORKDIR /app`

USER `<username>|<UID>`
---
> * 指定接下来运行命令的用户。
> * 例子: `USER www-data`

VOLUME `["/data"]`
---
> * 创建一个挂载点，指定数据卷以保持数据持久化。
> * 不含内容的目录会被 Docker 管理。

ARG `<name>[=<default value>]`
---
> * 设置构建参数，这些参数只能在构建阶段访问，与 ENV 不同的是它们不被持久保存。